<?php
/**
 * Faery Age Gate - Admin Settings osztály
 * 
 * Admin beállítások oldal a szövegek, színek, cookie beállításához.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FA_Age_Gate_Settings {

    /**
     * Option kulcs
     */
    const OPTION_KEY = 'fa_age_gate_options';

    /**
     * Alapértelmezett beállítások
     */
    public static function get_defaults() {
        return array(
            // Globális beállítások
            'global_age_gate'   => false,
            'min_age'           => 18,
            'cookie_days'       => 30,
            'redirect_on_deny'  => home_url(),
            
            // Szövegek
            'title'             => __( 'Age-restricted content', 'faery-age-gate' ),
            'subtitle'          => __( 'To view this content, you must verify that you are at least 18 years old.', 'faery-age-gate' ),
            'warning'           => __( 'Warning! This content is intended for adult audiences only. By proceeding, you confirm that you are over 18 years of age.', 'faery-age-gate' ),
            'btn_confirm'       => __( 'I am over 18', 'faery-age-gate' ),
            'btn_deny'          => __( 'I am under 18', 'faery-age-gate' ),
            'footer_text'       => __( 'Your age verification will be remembered for %d days.', 'faery-age-gate' ),
            
            // Színek
            'bg_color_1'        => '#1a1a2e',
            'bg_color_2'        => '#16213e',
            'accent_color'      => '#8b5cf6',
            'text_color'        => '#ffffff',
            
            // Elementor template
            'elementor_template_id' => 0,
        );
    }

    /**
     * Beállítások lekérése
     */
    public static function get_options() {
        $saved = get_option( self::OPTION_KEY, array() );
        return wp_parse_args( $saved, self::get_defaults() );
    }

    /**
     * Egy beállítás lekérése
     */
    public static function get_option( $key ) {
        $options = self::get_options();
        return isset( $options[ $key ] ) ? $options[ $key ] : null;
    }

    /**
     * Inicializálás
     */
    public function init() {
        add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    /**
     * Admin menü hozzáadása
     */
    public function add_menu_page() {
        add_options_page(
            __( 'Faery Age Gate', 'faery-age-gate' ),
            __( '🔞 Age Gate', 'faery-age-gate' ),
            'manage_options',
            'faery-age-gate',
            array( $this, 'render_settings_page' )
        );
    }

    /**
     * Settings regisztráció
     */
    public function register_settings() {
        register_setting(
            'fa_age_gate_settings',
            self::OPTION_KEY,
            array( $this, 'sanitize_options' )
        );

        // Általános beállítások szekció
        add_settings_section(
            'fa_general',
            __( 'General Settings', 'faery-age-gate' ),
            array( $this, 'section_general_callback' ),
            'faery-age-gate'
        );

        add_settings_field(
            'global_age_gate',
            __( 'Global Age Gate', 'faery-age-gate' ),
            array( $this, 'field_checkbox' ),
            'faery-age-gate',
            'fa_general',
            array( 
                'key' => 'global_age_gate', 
                'label' => __( 'Enable age gate for the entire website', 'faery-age-gate' ),
                'description' => __( 'When enabled, visitors must verify their age before accessing ANY page on the site. This overrides individual post settings.', 'faery-age-gate' )
            )
        );

        add_settings_field(
            'min_age',
            __( 'Minimum Age', 'faery-age-gate' ),
            array( $this, 'field_number' ),
            'faery-age-gate',
            'fa_general',
            array( 'key' => 'min_age', 'min' => 13, 'max' => 99 )
        );

        add_settings_field(
            'cookie_days',
            __( 'Cookie Duration (days)', 'faery-age-gate' ),
            array( $this, 'field_number' ),
            'faery-age-gate',
            'fa_general',
            array( 'key' => 'cookie_days', 'min' => 0, 'max' => 365, 'description' => __( '0 = session only', 'faery-age-gate' ) )
        );

        add_settings_field(
            'redirect_on_deny',
            __( 'Redirect URL on Deny', 'faery-age-gate' ),
            array( $this, 'field_url' ),
            'faery-age-gate',
            'fa_general',
            array( 'key' => 'redirect_on_deny' )
        );

        // Szövegek szekció
        add_settings_section(
            'fa_texts',
            __( 'Texts', 'faery-age-gate' ),
            array( $this, 'section_texts_callback' ),
            'faery-age-gate'
        );

        add_settings_field(
            'title',
            __( 'Title', 'faery-age-gate' ),
            array( $this, 'field_text' ),
            'faery-age-gate',
            'fa_texts',
            array( 'key' => 'title' )
        );

        add_settings_field(
            'subtitle',
            __( 'Subtitle', 'faery-age-gate' ),
            array( $this, 'field_textarea' ),
            'faery-age-gate',
            'fa_texts',
            array( 'key' => 'subtitle' )
        );

        add_settings_field(
            'warning',
            __( 'Warning Text', 'faery-age-gate' ),
            array( $this, 'field_textarea' ),
            'faery-age-gate',
            'fa_texts',
            array( 'key' => 'warning' )
        );

        add_settings_field(
            'btn_confirm',
            __( 'Confirm Button', 'faery-age-gate' ),
            array( $this, 'field_text' ),
            'faery-age-gate',
            'fa_texts',
            array( 'key' => 'btn_confirm' )
        );

        add_settings_field(
            'btn_deny',
            __( 'Deny Button', 'faery-age-gate' ),
            array( $this, 'field_text' ),
            'faery-age-gate',
            'fa_texts',
            array( 'key' => 'btn_deny' )
        );

        // Színek szekció
        add_settings_section(
            'fa_colors',
            __( 'Colors', 'faery-age-gate' ),
            array( $this, 'section_colors_callback' ),
            'faery-age-gate'
        );

        add_settings_field(
            'bg_color_1',
            __( 'Background Color 1', 'faery-age-gate' ),
            array( $this, 'field_color' ),
            'faery-age-gate',
            'fa_colors',
            array( 'key' => 'bg_color_1' )
        );

        add_settings_field(
            'bg_color_2',
            __( 'Background Color 2', 'faery-age-gate' ),
            array( $this, 'field_color' ),
            'faery-age-gate',
            'fa_colors',
            array( 'key' => 'bg_color_2' )
        );

        add_settings_field(
            'accent_color',
            __( 'Accent Color (Buttons)', 'faery-age-gate' ),
            array( $this, 'field_color' ),
            'faery-age-gate',
            'fa_colors',
            array( 'key' => 'accent_color' )
        );

        // Elementor szekció
        add_settings_section(
            'fa_elementor',
            __( 'Elementor Template', 'faery-age-gate' ),
            array( $this, 'section_elementor_callback' ),
            'faery-age-gate'
        );

        add_settings_field(
            'elementor_template_id',
            __( 'Custom Template', 'faery-age-gate' ),
            array( $this, 'field_elementor_template' ),
            'faery-age-gate',
            'fa_elementor'
        );
    }

    /**
     * Szekció callback-ek
     */
    public function section_general_callback() {
        echo '<p>' . esc_html__( 'Configure basic age gate settings.', 'faery-age-gate' ) . '</p>';
    }

    public function section_texts_callback() {
        echo '<p>' . esc_html__( 'Customize the texts shown on the age gate page.', 'faery-age-gate' ) . '</p>';
    }

    public function section_colors_callback() {
        echo '<p>' . esc_html__( 'Customize the colors of the default age gate template.', 'faery-age-gate' ) . '</p>';
    }

    public function section_elementor_callback() {
        if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
            echo '<p style="color: #d63638;">' . esc_html__( 'Elementor is not active. Install Elementor to use custom templates.', 'faery-age-gate' ) . '</p>';
        } else {
            echo '<p>' . esc_html__( 'Select an Elementor template to use instead of the default age gate design.', 'faery-age-gate' ) . '</p>';
        }
    }

    /**
     * Field renderek
     */
    public function field_number( $args ) {
        $options = self::get_options();
        $value = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : '';
        $min = isset( $args['min'] ) ? $args['min'] : 0;
        $max = isset( $args['max'] ) ? $args['max'] : 999;
        ?>
        <input type="number" 
               name="<?php echo esc_attr( self::OPTION_KEY . '[' . $args['key'] . ']' ); ?>" 
               value="<?php echo esc_attr( $value ); ?>"
               min="<?php echo esc_attr( $min ); ?>"
               max="<?php echo esc_attr( $max ); ?>"
               class="small-text"
        />
        <?php if ( isset( $args['description'] ) ) : ?>
            <p class="description"><?php echo esc_html( $args['description'] ); ?></p>
        <?php endif;
    }

    public function field_text( $args ) {
        $options = self::get_options();
        $value = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : '';
        ?>
        <input type="text" 
               name="<?php echo esc_attr( self::OPTION_KEY . '[' . $args['key'] . ']' ); ?>" 
               value="<?php echo esc_attr( $value ); ?>"
               class="regular-text"
        />
        <?php
    }

    public function field_textarea( $args ) {
        $options = self::get_options();
        $value = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : '';
        ?>
        <textarea name="<?php echo esc_attr( self::OPTION_KEY . '[' . $args['key'] . ']' ); ?>" 
                  rows="3" 
                  class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
        <?php
    }

    public function field_url( $args ) {
        $options = self::get_options();
        $value = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : '';
        ?>
        <input type="url" 
               name="<?php echo esc_attr( self::OPTION_KEY . '[' . $args['key'] . ']' ); ?>" 
               value="<?php echo esc_url( $value ); ?>"
               class="regular-text"
               placeholder="<?php echo esc_attr( home_url() ); ?>"
        />
        <?php
    }

    public function field_color( $args ) {
        $options = self::get_options();
        $value = isset( $options[ $args['key'] ] ) ? $options[ $args['key'] ] : '';
        ?>
        <input type="color" 
               name="<?php echo esc_attr( self::OPTION_KEY . '[' . $args['key'] . ']' ); ?>" 
               value="<?php echo esc_attr( $value ); ?>"
        />
        <?php
    }

    public function field_checkbox( $args ) {
        $options = self::get_options();
        $checked = ! empty( $options[ $args['key'] ] );
        ?>
        <label>
            <input type="checkbox" 
                   name="<?php echo esc_attr( self::OPTION_KEY . '[' . $args['key'] . ']' ); ?>" 
                   value="1"
                   <?php checked( $checked ); ?>
            />
            <?php echo esc_html( $args['label'] ); ?>
        </label>
        <?php if ( isset( $args['description'] ) ) : ?>
            <p class="description"><?php echo esc_html( $args['description'] ); ?></p>
        <?php endif;
    }

    public function field_elementor_template() {
        if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
            echo '<p class="description">' . esc_html__( 'Elementor is required for this feature.', 'faery-age-gate' ) . '</p>';
            return;
        }

        $options = self::get_options();
        $selected = isset( $options['elementor_template_id'] ) ? $options['elementor_template_id'] : 0;

        // Elementor sablonok lekérése
        $templates = get_posts( array(
            'post_type'      => 'elementor_library',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ) );

        ?>
        <select name="<?php echo esc_attr( self::OPTION_KEY . '[elementor_template_id]' ); ?>">
            <option value="0"><?php esc_html_e( '— Use default template —', 'faery-age-gate' ); ?></option>
            <?php foreach ( $templates as $template ) : ?>
                <option value="<?php echo esc_attr( $template->ID ); ?>" <?php selected( $selected, $template->ID ); ?>>
                    <?php echo esc_html( $template->post_title ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="description">
            <?php esc_html_e( 'Create a template in Elementor > Templates, then select it here. Use the [fa_age_gate_form] shortcode for the buttons.', 'faery-age-gate' ); ?>
        </p>
        <?php
    }

    /**
     * Beállítások sanitizálása
     */
    public function sanitize_options( $input ) {
        $sanitized = array();

        $sanitized['global_age_gate'] = ! empty( $input['global_age_gate'] );
        $sanitized['min_age'] = isset( $input['min_age'] ) ? absint( $input['min_age'] ) : 18;
        $sanitized['cookie_days'] = isset( $input['cookie_days'] ) ? absint( $input['cookie_days'] ) : 30;
        $sanitized['redirect_on_deny'] = isset( $input['redirect_on_deny'] ) ? esc_url_raw( $input['redirect_on_deny'] ) : home_url();

        $sanitized['title'] = isset( $input['title'] ) ? sanitize_text_field( $input['title'] ) : '';
        $sanitized['subtitle'] = isset( $input['subtitle'] ) ? sanitize_textarea_field( $input['subtitle'] ) : '';
        $sanitized['warning'] = isset( $input['warning'] ) ? sanitize_textarea_field( $input['warning'] ) : '';
        $sanitized['btn_confirm'] = isset( $input['btn_confirm'] ) ? sanitize_text_field( $input['btn_confirm'] ) : '';
        $sanitized['btn_deny'] = isset( $input['btn_deny'] ) ? sanitize_text_field( $input['btn_deny'] ) : '';
        $sanitized['footer_text'] = isset( $input['footer_text'] ) ? sanitize_textarea_field( $input['footer_text'] ) : '';

        $sanitized['bg_color_1'] = isset( $input['bg_color_1'] ) ? sanitize_hex_color( $input['bg_color_1'] ) : '#1a1a2e';
        $sanitized['bg_color_2'] = isset( $input['bg_color_2'] ) ? sanitize_hex_color( $input['bg_color_2'] ) : '#16213e';
        $sanitized['accent_color'] = isset( $input['accent_color'] ) ? sanitize_hex_color( $input['accent_color'] ) : '#8b5cf6';
        $sanitized['text_color'] = isset( $input['text_color'] ) ? sanitize_hex_color( $input['text_color'] ) : '#ffffff';

        $sanitized['elementor_template_id'] = isset( $input['elementor_template_id'] ) ? absint( $input['elementor_template_id'] ) : 0;

        return $sanitized;
    }

    /**
     * Settings oldal renderelése
     */
    public function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( '🔞 Faery Age Gate Settings', 'faery-age-gate' ); ?></h1>

            <form method="post" action="options.php">
                <?php
                settings_fields( 'fa_age_gate_settings' );
                do_settings_sections( 'faery-age-gate' );
                submit_button();
                ?>
            </form>

            <hr>
            <h2><?php esc_html_e( 'Shortcodes', 'faery-age-gate' ); ?></h2>
            <p><?php esc_html_e( 'Use these shortcodes in your Elementor template:', 'faery-age-gate' ); ?></p>
            <table class="widefat" style="max-width: 600px;">
                <tr>
                    <td><code>[fa_age_gate_form]</code></td>
                    <td><?php esc_html_e( 'Displays both confirm and deny buttons', 'faery-age-gate' ); ?></td>
                </tr>
                <tr>
                    <td><code>[fa_age_gate_confirm_btn]</code></td>
                    <td><?php esc_html_e( 'Displays only the confirm button', 'faery-age-gate' ); ?></td>
                </tr>
                <tr>
                    <td><code>[fa_age_gate_deny_btn]</code></td>
                    <td><?php esc_html_e( 'Displays only the deny button', 'faery-age-gate' ); ?></td>
                </tr>
            </table>
        </div>
        <?php
    }
}
