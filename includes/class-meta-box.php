<?php
/**
 * Faery Age Gate - Admin Meta Box osztály
 * 
 * Kezeli:
 * - Meta box megjelenítése a bejegyzés szerkesztőben
 * - Meta mentése
 * - Gutenberg támogatás (register_post_meta)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FA_Age_Gate_Meta_Box {

    /**
     * Post meta kulcs
     */
    const META_KEY = '_fa_age_restricted';

    /**
     * Nonce action
     */
    const NONCE_ACTION = 'fa_age_gate_meta_box';

    /**
     * Nonce field name
     */
    const NONCE_NAME = 'fa_age_gate_meta_nonce';

    /**
     * Inicializálás
     */
    public function init() {
        // Meta box hozzáadása
        add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );

        // Meta mentése
        add_action( 'save_post', array( $this, 'save_meta' ), 10, 2 );

        // Gutenberg támogatás - post meta regisztráció
        add_action( 'init', array( $this, 'register_meta' ) );

        // Admin oszlop hozzáadása a bejegyzés listához
        add_filter( 'manage_posts_columns', array( $this, 'add_admin_column' ) );
        add_action( 'manage_posts_custom_column', array( $this, 'render_admin_column' ), 10, 2 );

        // Admin CSS
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_styles' ) );
    }

    /**
     * Post meta regisztráció (Gutenberg kompatibilitás)
     */
    public function register_meta() {
        register_post_meta( 'post', self::META_KEY, array(
            'show_in_rest'      => true,
            'single'            => true,
            'type'              => 'string',
            'sanitize_callback' => array( $this, 'sanitize_meta' ),
            'auth_callback'     => function() {
                return current_user_can( 'edit_posts' );
            },
        ) );
    }

    /**
     * Meta sanitizálás
     */
    public function sanitize_meta( $value ) {
        return '1' === $value ? '1' : '';
    }

    /**
     * Meta box hozzáadása
     */
    public function add_meta_box() {
        add_meta_box(
            'fa_age_gate_meta_box',
            __( '🔞 Age Rating', 'faery-age-gate' ),
            array( $this, 'render_meta_box' ),
            'post',
            'side',
            'high'
        );
    }

    /**
     * Meta box renderelése
     */
    public function render_meta_box( $post ) {
        // Nonce mező
        wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );

        // Jelenlegi érték
        $is_restricted = get_post_meta( $post->ID, self::META_KEY, true );
        $checked = ( '1' === $is_restricted ) ? 'checked' : '';

        ?>
        <div class="fa-age-gate-meta-box">
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 8px 0;">
                <input 
                    type="checkbox" 
                    name="<?php echo esc_attr( self::META_KEY ); ?>" 
                    value="1" 
                    <?php echo $checked; ?>
                    style="width: 18px; height: 18px;"
                />
                <span style="font-weight: 500;"><?php esc_html_e( 'This is 18+ content', 'faery-age-gate' ); ?></span>
            </label>
            <p class="description" style="margin-top: 8px; color: #666;">
                <?php esc_html_e( 'If checked, visitors can only see the content after age verification.', 'faery-age-gate' ); ?>
            </p>
        </div>
        <?php
    }

    /**
     * Meta mentése
     */
    public function save_meta( $post_id, $post ) {
        // Autosave ellenőrzés
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        // Nonce ellenőrzés
        if ( ! isset( $_POST[ self::NONCE_NAME ] ) || 
             ! wp_verify_nonce( $_POST[ self::NONCE_NAME ], self::NONCE_ACTION ) ) {
            return;
        }

        // Jogosultság ellenőrzés
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // Post type ellenőrzés
        if ( 'post' !== $post->post_type ) {
            return;
        }

        // Érték mentése
        if ( isset( $_POST[ self::META_KEY ] ) && '1' === $_POST[ self::META_KEY ] ) {
            update_post_meta( $post_id, self::META_KEY, '1' );
        } else {
            delete_post_meta( $post_id, self::META_KEY );
        }
    }

    /**
     * Admin oszlop hozzáadása
     */
    public function add_admin_column( $columns ) {
        $new_columns = array();

        foreach ( $columns as $key => $value ) {
            $new_columns[ $key ] = $value;

            // A cím után szúrjuk be
            if ( 'title' === $key ) {
                $new_columns['fa_age_gate'] = '🔞';
            }
        }

        return $new_columns;
    }

    /**
     * Admin oszlop renderelése
     */
    public function render_admin_column( $column, $post_id ) {
        if ( 'fa_age_gate' !== $column ) {
            return;
        }

        $is_restricted = get_post_meta( $post_id, self::META_KEY, true );

        if ( '1' === $is_restricted ) {
            echo '<span title="18+ tartalom" style="font-size: 16px;">🔞</span>';
        } else {
            echo '<span style="color: #ccc;">—</span>';
        }
    }

    /**
     * Admin stílusok
     */
    public function admin_styles( $hook ) {
        global $post_type;

        if ( 'post' !== $post_type ) {
            return;
        }

        // Oszlop szélesség beállítása
        ?>
        <style>
            .column-fa_age_gate {
                width: 40px;
                text-align: center;
            }
        </style>
        <?php
    }
}
