<?php
/**
 * Faery Age Gate - Fő logika osztály
 * 
 * Kezeli:
 * - template_redirect: age gate megjelenítése védett tartalomnál
 * - init: form feldolgozás (cookie beállítás)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FA_Age_Gate {

    /**
     * Cookie név
     */
    const COOKIE_NAME = 'fa_age_verified_18';

    /**
     * Cookie érvényesség napokban (fallback)
     */
    const COOKIE_DAYS_DEFAULT = 30;

    /**
     * Post meta kulcs
     */
    const META_KEY = '_fa_age_restricted';

    /**
     * Form action neve
     */
    const FORM_ACTION = 'fa_age_verify';

    /**
     * Inicializálás - hookok regisztrálása
     */
    public function init() {
        // Form feldolgozás (cookie beállítás) - korán kell futnia
        add_action( 'init', array( $this, 'handle_age_verification' ), 5 );

        // Template redirect - age gate megjelenítése
        add_action( 'template_redirect', array( $this, 'maybe_show_age_gate' ), 1 );

        // CSS betöltése
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
    }

    /**
     * Form feldolgozás - "Elmúltam 18" gomb kezelése
     */
    public function handle_age_verification() {
        // Csak POST kérés esetén
        if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
            return;
        }

        // Ellenőrizzük, hogy a mi formunk-e
        if ( ! isset( $_POST['fa_age_gate_action'] ) ) {
            return;
        }

        // Nonce ellenőrzés
        if ( ! isset( $_POST['fa_age_gate_nonce'] ) || 
             ! wp_verify_nonce( $_POST['fa_age_gate_nonce'], self::FORM_ACTION ) ) {
            wp_die( 
                __( 'Security check failed.', 'faery-age-gate' ), 
                __( 'Error', 'faery-age-gate' ), 
                array( 'response' => 403 ) 
            );
        }

        $action = sanitize_text_field( $_POST['fa_age_gate_action'] );
        $redirect_url = isset( $_POST['fa_redirect_url'] ) ? esc_url_raw( $_POST['fa_redirect_url'] ) : home_url();
        
        // Biztonsági ellenőrzés: csak saját domain-re redirect
        $redirect_url = wp_validate_redirect( $redirect_url, home_url() );

        if ( 'confirm' === $action ) {
            // Elmúltam 18 - cookie beállítása
            $this->set_age_cookie();
            
            // Vissza a cikkre
            wp_safe_redirect( $redirect_url );
            exit;

        } elseif ( 'deny' === $action ) {
            // Nem múltam el 18 - redirect beállított URL-re
            $redirect_deny = FA_Age_Gate_Settings::get_option( 'redirect_on_deny' );
            if ( empty( $redirect_deny ) ) {
                $redirect_deny = home_url();
            }
            // Biztonsági ellenőrzés a deny redirect-nél is
            $redirect_deny = wp_validate_redirect( $redirect_deny, home_url() );
            wp_safe_redirect( $redirect_deny );
            exit;
        }
    }

    /**
     * Age gate megjelenítése ha szükséges
     */
    public function maybe_show_age_gate() {
        // Admin felületen ne fusson
        if ( is_admin() ) {
            return;
        }

        // Elementor szerkesztő és preview módban ne fusson
        if ( ! empty( $_GET['elementor-preview'] ) || 
             ! empty( $_GET['elementor_library'] ) || 
             ( ! empty( $_GET['action'] ) && 'elementor' === $_GET['action'] ) ) {
            return;
        }

        // Elementor szerkesztő módban ne fusson (ha már inicializálódott)
        if ( defined( 'ELEMENTOR_VERSION' ) ) {
            if ( \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
                return;
            }
            if ( isset( \Elementor\Plugin::$instance->editor ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                return;
            }
        }

        // Ha már van cookie, engedjük tovább
        if ( $this->has_age_cookie() ) {
            return;
        }

        // Globális age gate ellenőrzés
        $global_age_gate = FA_Age_Gate_Settings::get_option( 'global_age_gate' );
        
        if ( $global_age_gate ) {
            // Globális mód: minden oldal védett
            $post_id = get_queried_object_id();
            $current_url = $this->get_current_url();
            $this->render_age_gate( $post_id, $current_url );
            exit;
        }

        // Egyedi bejegyzés mód: csak megjelölt cikkek
        if ( ! is_singular( 'post' ) ) {
            return;
        }

        $post_id = get_queried_object_id();

        // Ellenőrizzük, hogy 18+ tartalom-e
        if ( ! $this->is_age_restricted( $post_id ) ) {
            return;
        }

        // Age gate megjelenítése - a cikk tartalma NEM kerül kiküldésre!
        $this->render_age_gate( $post_id );
        exit;
    }

    /**
     * Aktuális URL lekérése (biztonságos módon)
     */
    private function get_current_url() {
        global $wp;
        if ( isset( $wp->request ) ) {
            return home_url( add_query_arg( array(), $wp->request ) );
        }
        return home_url();
    }

    /**
     * Ellenőrzi, hogy a bejegyzés 18+ tartalom-e
     */
    public function is_age_restricted( $post_id ) {
        $restricted = get_post_meta( $post_id, self::META_KEY, true );
        return ( '1' === $restricted );
    }

    /**
     * Ellenőrzi, hogy van-e érvényes age verification cookie
     */
    public function has_age_cookie() {
        return isset( $_COOKIE[ self::COOKIE_NAME ] ) && '1' === $_COOKIE[ self::COOKIE_NAME ];
    }

    /**
     * Age verification cookie beállítása
     */
    private function set_age_cookie() {
        $cookie_days = FA_Age_Gate_Settings::get_option( 'cookie_days' );
        if ( $cookie_days === null || $cookie_days === '' ) {
            $cookie_days = self::COOKIE_DAYS_DEFAULT;
        }
        
        // 0 = session cookie
        $expire = ( $cookie_days > 0 ) ? time() + ( $cookie_days * DAY_IN_SECONDS ) : 0;
        
        setcookie(
            self::COOKIE_NAME,
            '1',
            array(
                'expires'  => $expire,
                'path'     => COOKIEPATH,
                'domain'   => COOKIE_DOMAIN,
                'secure'   => is_ssl(),
                'httponly' => true,
                'samesite' => 'Lax',
            )
        );

        // Azonnal beállítjuk a $_COOKIE-ban is, hogy a redirect után működjön
        $_COOKIE[ self::COOKIE_NAME ] = '1';
    }

    /**
     * Age gate sablon renderelése
     */
    private function render_age_gate( $post_id, $current_url = null ) {
        // Adatok a sablonhoz
        $post_title = $post_id ? get_the_title( $post_id ) : get_bloginfo( 'name' );
        
        if ( ! $current_url ) {
            $current_url = $post_id ? get_permalink( $post_id ) : $this->get_current_url();
        }
        
        $nonce = wp_create_nonce( self::FORM_ACTION );
        $options = FA_Age_Gate_Settings::get_options();

        // Először próbáljuk az Elementor sablont
        if ( FA_Age_Gate_Elementor::has_elementor_template() ) {
            $rendered = FA_Age_Gate_Elementor::render_elementor_template( $post_id, $current_url, $nonce );
            if ( $rendered ) {
                return;
            }
        }

        // Alapértelmezett sablon betöltése
        $template = FA_AGE_GATE_PLUGIN_DIR . 'templates/age-gate.php';

        if ( file_exists( $template ) ) {
            // Változók elérhetővé tétele a sablonban
            include $template;
        } else {
            // Fallback ha nincs sablon
            wp_die( 
                __( 'This content is for adults only.', 'faery-age-gate' ), 
                __( '18+ Content', 'faery-age-gate' ) 
            );
        }
    }

    /**
     * Frontend CSS betöltése
     */
    public function enqueue_styles() {
        // Ha már van cookie, nem kell CSS
        if ( $this->has_age_cookie() ) {
            return;
        }

        // Globális age gate
        $global_age_gate = FA_Age_Gate_Settings::get_option( 'global_age_gate' );
        
        if ( $global_age_gate ) {
            wp_enqueue_style(
                'fa-age-gate',
                FA_AGE_GATE_PLUGIN_URL . 'assets/css/age-gate.css',
                array(),
                FA_AGE_GATE_VERSION
            );
            return;
        }

        // Egyedi bejegyzés mód
        if ( ! is_singular( 'post' ) ) {
            return;
        }

        $post_id = get_queried_object_id();

        if ( $this->is_age_restricted( $post_id ) ) {
            wp_enqueue_style(
                'fa-age-gate',
                FA_AGE_GATE_PLUGIN_URL . 'assets/css/age-gate.css',
                array(),
                FA_AGE_GATE_VERSION
            );
        }
    }
}
