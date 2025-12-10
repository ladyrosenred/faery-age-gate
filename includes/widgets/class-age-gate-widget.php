<?php
/**
 * Faery Age Gate - Elementor Widget
 * 
 * Elementor widget az age gate formhoz.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FA_Age_Gate_Widget extends \Elementor\Widget_Base {

    /**
     * Widget neve
     */
    public function get_name() {
        return 'fa_age_gate_form';
    }

    /**
     * Widget címe
     */
    public function get_title() {
        return __( 'Age Gate Form', 'faery-age-gate' );
    }

    /**
     * Widget ikon
     */
    public function get_icon() {
        return 'eicon-lock-user';
    }

    /**
     * Widget kategória
     */
    public function get_categories() {
        return [ 'general' ];
    }

    /**
     * Widget kulcsszavak
     */
    public function get_keywords() {
        return [ 'age', 'gate', '18+', 'verify', 'adult', 'restricted' ];
    }

    /**
     * Widget kontrollok regisztrálása
     */
    protected function register_controls() {

        // Content szekció
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'faery-age-gate' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_confirm',
            [
                'label'        => __( 'Show Confirm Button', 'faery-age-gate' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'faery-age-gate' ),
                'label_off'    => __( 'No', 'faery-age-gate' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'confirm_text',
            [
                'label'       => __( 'Confirm Button Text', 'faery-age-gate' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => __( 'I am over 18', 'faery-age-gate' ),
                'condition'   => [
                    'show_confirm' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_deny',
            [
                'label'        => __( 'Show Deny Button', 'faery-age-gate' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'faery-age-gate' ),
                'label_off'    => __( 'No', 'faery-age-gate' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'deny_text',
            [
                'label'       => __( 'Deny Button Text', 'faery-age-gate' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'placeholder' => __( 'I am under 18', 'faery-age-gate' ),
                'condition'   => [
                    'show_deny' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'   => __( 'Layout', 'faery-age-gate' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'vertical',
                'options' => [
                    'vertical'   => __( 'Vertical', 'faery-age-gate' ),
                    'horizontal' => __( 'Horizontal', 'faery-age-gate' ),
                ],
            ]
        );

        $this->end_controls_section();

        // Style szekció - Confirm gomb
        $this->start_controls_section(
            'style_confirm_section',
            [
                'label'     => __( 'Confirm Button', 'faery-age-gate' ),
                'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_confirm' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'confirm_bg_color',
            [
                'label'     => __( 'Background Color', 'faery-age-gate' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#8b5cf6',
                'selectors' => [
                    '{{WRAPPER}} .fa-age-gate-btn-confirm' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'confirm_text_color',
            [
                'label'     => __( 'Text Color', 'faery-age-gate' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .fa-age-gate-btn-confirm' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'confirm_typography',
                'selector' => '{{WRAPPER}} .fa-age-gate-btn-confirm',
            ]
        );

        $this->add_responsive_control(
            'confirm_padding',
            [
                'label'      => __( 'Padding', 'faery-age-gate' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fa-age-gate-btn-confirm' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'confirm_border_radius',
            [
                'label'      => __( 'Border Radius', 'faery-age-gate' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fa-age-gate-btn-confirm' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style szekció - Deny gomb
        $this->start_controls_section(
            'style_deny_section',
            [
                'label'     => __( 'Deny Button', 'faery-age-gate' ),
                'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_deny' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'deny_bg_color',
            [
                'label'     => __( 'Background Color', 'faery-age-gate' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255,255,255,0.1)',
                'selectors' => [
                    '{{WRAPPER}} .fa-age-gate-btn-deny' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'deny_text_color',
            [
                'label'     => __( 'Text Color', 'faery-age-gate' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .fa-age-gate-btn-deny' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'deny_typography',
                'selector' => '{{WRAPPER}} .fa-age-gate-btn-deny',
            ]
        );

        $this->add_responsive_control(
            'deny_padding',
            [
                'label'      => __( 'Padding', 'faery-age-gate' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fa-age-gate-btn-deny' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'deny_border_radius',
            [
                'label'      => __( 'Border Radius', 'faery-age-gate' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .fa-age-gate-btn-deny' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Widget renderelése
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $options = FA_Age_Gate_Settings::get_options();

        global $fa_age_gate_data;

        // Szerkesztő módban placeholder megjelenítése
        if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
            $fa_age_gate_data = array(
                'post_id'     => 0,
                'current_url' => '#',
                'nonce'       => 'preview-nonce',
            );
        }

        if ( empty( $fa_age_gate_data ) ) {
            echo '<p style="padding: 20px; background: #f0f0f0; text-align: center;">';
            echo esc_html__( 'Age Gate Form - This will only appear on age-restricted pages.', 'faery-age-gate' );
            echo '</p>';
            return;
        }

        $layout_class = 'vertical' === $settings['layout'] ? 'fa-layout-vertical' : 'fa-layout-horizontal';
        ?>
        <div class="fa-age-gate-widget <?php echo esc_attr( $layout_class ); ?>">
            <?php if ( 'yes' === $settings['show_confirm'] ) : ?>
                <form method="post" action="" class="fa-age-gate-confirm-form">
                    <input type="hidden" name="fa_age_gate_nonce" value="<?php echo esc_attr( $fa_age_gate_data['nonce'] ); ?>">
                    <input type="hidden" name="fa_age_gate_action" value="confirm">
                    <input type="hidden" name="fa_redirect_url" value="<?php echo esc_url( $fa_age_gate_data['current_url'] ); ?>">
                    <button type="submit" class="fa-age-gate-btn fa-age-gate-btn-confirm">
                        ✓ <?php echo esc_html( ! empty( $settings['confirm_text'] ) ? $settings['confirm_text'] : $options['btn_confirm'] ); ?>
                    </button>
                </form>
            <?php endif; ?>

            <?php if ( 'yes' === $settings['show_deny'] ) : ?>
                <form method="post" action="" class="fa-age-gate-deny-form">
                    <input type="hidden" name="fa_age_gate_nonce" value="<?php echo esc_attr( $fa_age_gate_data['nonce'] ); ?>">
                    <input type="hidden" name="fa_age_gate_action" value="deny">
                    <button type="submit" class="fa-age-gate-btn fa-age-gate-btn-deny">
                        ✗ <?php echo esc_html( ! empty( $settings['deny_text'] ) ? $settings['deny_text'] : $options['btn_deny'] ); ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <style>
            .fa-age-gate-widget {
                display: flex;
                gap: 12px;
            }
            .fa-layout-vertical {
                flex-direction: column;
            }
            .fa-layout-horizontal {
                flex-direction: row;
                justify-content: center;
            }
            .fa-age-gate-widget .fa-age-gate-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 16px 32px;
                font-size: 16px;
                font-weight: 600;
                border-radius: 12px;
                cursor: pointer;
                transition: all 0.2s ease;
                border: none;
                text-decoration: none;
            }
            .fa-age-gate-widget form {
                display: flex;
            }
            .fa-age-gate-widget .fa-age-gate-btn-confirm {
                flex: 1;
            }
            .fa-age-gate-widget .fa-age-gate-btn-deny {
                flex: 1;
            }
        </style>
        <?php
    }
}
