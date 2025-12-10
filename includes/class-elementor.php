<?php
/**
 * Faery Age Gate - Elementor integráció
 * 
 * Kezeli:
 * - Elementor template használata age gate-hez
 * - Shortcode-ok a formokhoz
 * - Elementor widget (opcionális)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FA_Age_Gate_Elementor {

    /**
     * Inicializálás
     */
    public function init() {
        // Shortcode-ok regisztrálása (mindig, Elementor nélkül is működnek)
        add_shortcode( 'fa_age_gate_form', array( $this, 'shortcode_form' ) );
        add_shortcode( 'fa_age_gate_confirm_btn', array( $this, 'shortcode_confirm_btn' ) );
        add_shortcode( 'fa_age_gate_deny_btn', array( $this, 'shortcode_deny_btn' ) );

        // Elementor widget regisztrálás (ha Elementor aktív)
        if ( defined( 'ELEMENTOR_VERSION' ) ) {
            add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
        }
    }

    /**
     * Ellenőrzi, hogy van-e Elementor sablon beállítva
     */
    public static function has_elementor_template() {
        if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
            return false;
        }

        $template_id = FA_Age_Gate_Settings::get_option( 'elementor_template_id' );
        return ! empty( $template_id ) && $template_id > 0;
    }

    /**
     * Elementor sablon renderelése
     */
    public static function render_elementor_template( $post_id, $current_url, $nonce ) {
        if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
            return false;
        }

        $template_id = FA_Age_Gate_Settings::get_option( 'elementor_template_id' );

        if ( empty( $template_id ) || $template_id <= 0 ) {
            return false;
        }

        // Változók globálisan elérhetővé tétele a shortcode-oknak
        global $fa_age_gate_data;
        $fa_age_gate_data = array(
            'post_id'     => $post_id,
            'current_url' => $current_url,
            'nonce'       => $nonce,
        );

        // Elementor sablon renderelése
        $content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id );

        if ( empty( $content ) ) {
            return false;
        }

        // Teljes HTML oldal kiküldése
        $options = FA_Age_Gate_Settings::get_options();
        ?>
        <!DOCTYPE html>
        <html <?php language_attributes(); ?>>
        <head>
            <meta charset="<?php bloginfo( 'charset' ); ?>">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta name="robots" content="noindex, nofollow">
            <title><?php echo esc_html( $options['title'] ); ?> - <?php bloginfo( 'name' ); ?></title>
            <?php wp_head(); ?>
            <style>
                body.fa-age-gate-elementor {
                    margin: 0;
                    padding: 0;
                    min-height: 100vh;
                }
            </style>
        </head>
        <body class="fa-age-gate-elementor">
            <?php
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor content is already sanitized by Elementor's internal processing
            echo $content;
            ?>
            <?php wp_footer(); ?>
        </body>
        </html>
        <?php

        return true;
    }

    /**
     * Form shortcode - mindkét gomb
     */
    public function shortcode_form( $atts ) {
        $atts = shortcode_atts( array(
            'class' => '',
        ), $atts );

        global $fa_age_gate_data;
        
        if ( empty( $fa_age_gate_data ) ) {
            return '<!-- Age Gate form only works on age-restricted pages -->';
        }

        $options = FA_Age_Gate_Settings::get_options();
        $extra_class = ! empty( $atts['class'] ) ? ' ' . esc_attr( $atts['class'] ) : '';

        ob_start();
        ?>
        <div class="fa-age-gate-form<?php echo $extra_class; ?>">
            <?php echo $this->render_confirm_form( $fa_age_gate_data, $options ); ?>
            <?php echo $this->render_deny_form( $fa_age_gate_data, $options ); ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Confirm gomb shortcode
     */
    public function shortcode_confirm_btn( $atts ) {
        $atts = shortcode_atts( array(
            'class' => '',
            'text'  => '',
        ), $atts );

        global $fa_age_gate_data;
        
        if ( empty( $fa_age_gate_data ) ) {
            return '';
        }

        $options = FA_Age_Gate_Settings::get_options();
        
        if ( ! empty( $atts['text'] ) ) {
            $options['btn_confirm'] = $atts['text'];
        }

        return $this->render_confirm_form( $fa_age_gate_data, $options, $atts['class'] );
    }

    /**
     * Deny gomb shortcode
     */
    public function shortcode_deny_btn( $atts ) {
        $atts = shortcode_atts( array(
            'class' => '',
            'text'  => '',
        ), $atts );

        global $fa_age_gate_data;
        
        if ( empty( $fa_age_gate_data ) ) {
            return '';
        }

        $options = FA_Age_Gate_Settings::get_options();
        
        if ( ! empty( $atts['text'] ) ) {
            $options['btn_deny'] = $atts['text'];
        }

        return $this->render_deny_form( $fa_age_gate_data, $options, $atts['class'] );
    }

    /**
     * Confirm form renderelése
     */
    private function render_confirm_form( $data, $options, $extra_class = '' ) {
        $class = 'fa-age-gate-btn fa-age-gate-btn-confirm';
        if ( ! empty( $extra_class ) ) {
            $class .= ' ' . esc_attr( $extra_class );
        }

        ob_start();
        ?>
        <form method="post" action="" class="fa-age-gate-confirm-form">
            <input type="hidden" name="fa_age_gate_nonce" value="<?php echo esc_attr( $data['nonce'] ); ?>">
            <input type="hidden" name="fa_age_gate_action" value="confirm">
            <input type="hidden" name="fa_redirect_url" value="<?php echo esc_url( $data['current_url'] ); ?>">
            <button type="submit" class="<?php echo esc_attr( $class ); ?>">
                ✓ <?php echo esc_html( $options['btn_confirm'] ); ?>
            </button>
        </form>
        <?php
        return ob_get_clean();
    }

    /**
     * Deny form renderelése
     */
    private function render_deny_form( $data, $options, $extra_class = '' ) {
        $class = 'fa-age-gate-btn fa-age-gate-btn-deny';
        if ( ! empty( $extra_class ) ) {
            $class .= ' ' . esc_attr( $extra_class );
        }

        ob_start();
        ?>
        <form method="post" action="" class="fa-age-gate-deny-form">
            <input type="hidden" name="fa_age_gate_nonce" value="<?php echo esc_attr( $data['nonce'] ); ?>">
            <input type="hidden" name="fa_age_gate_action" value="deny">
            <button type="submit" class="<?php echo esc_attr( $class ); ?>">
                ✗ <?php echo esc_html( $options['btn_deny'] ); ?>
            </button>
        </form>
        <?php
        return ob_get_clean();
    }

    /**
     * Elementor widget regisztrálás
     */
    public function register_widgets( $widgets_manager ) {
        require_once FA_AGE_GATE_PLUGIN_DIR . 'includes/widgets/class-age-gate-widget.php';
        $widgets_manager->register( new FA_Age_Gate_Widget() );
    }
}
