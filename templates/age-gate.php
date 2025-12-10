<?php
/**
 * Faery Age Gate - Age Gate sablon
 * 
 * Ez a sablon jelenik meg a 18+ tartalmak előtt.
 * A cikk tartalma NEM kerül kiküldésre amíg ez látszik!
 * 
 * Elérhető változók:
 * - $post_id: A védett bejegyzés ID-ja
 * - $post_title: A bejegyzés címe
 * - $current_url: Az aktuális URL (redirect cél)
 * - $nonce: Biztonsági token a formhoz
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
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
        /* Kritikus CSS inline - gyors betöltés */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.fa-age-gate-body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            background: linear-gradient(135deg, <?php echo esc_attr( $options['bg_color_1'] ); ?> 0%, <?php echo esc_attr( $options['bg_color_2'] ); ?> 50%, <?php echo esc_attr( $options['bg_color_1'] ); ?> 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #fff;
        }

        .fa-age-gate-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 48px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .fa-age-gate-icon {
            font-size: 64px;
            margin-bottom: 24px;
            display: block;
        }

        .fa-age-gate-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 16px;
            color: #fff;
        }

        .fa-age-gate-subtitle {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .fa-age-gate-warning {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 32px;
        }

        .fa-age-gate-warning-text {
            color: #fca5a5;
            font-size: 14px;
            line-height: 1.5;
        }

        .fa-age-gate-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .fa-age-gate-btn {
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

        .fa-age-gate-btn-confirm {
            background: linear-gradient(135deg, <?php echo esc_attr( $options['accent_color'] ); ?> 0%, <?php echo esc_attr( $options['accent_color'] ); ?>dd 100%);
            color: #fff;
        }

        .fa-age-gate-btn-confirm:hover {
            background: linear-gradient(135deg, <?php echo esc_attr( $options['accent_color'] ); ?>ee 0%, <?php echo esc_attr( $options['accent_color'] ); ?> 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px <?php echo esc_attr( $options['accent_color'] ); ?>80;
        }

        .fa-age-gate-btn-deny {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .fa-age-gate-btn-deny:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .fa-age-gate-footer {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .fa-age-gate-footer-text {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.4);
            line-height: 1.5;
        }

        .fa-age-gate-site-name {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .fa-age-gate-container {
                padding: 32px 24px;
                border-radius: 16px;
            }

            .fa-age-gate-icon {
                font-size: 48px;
            }

            .fa-age-gate-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body class="fa-age-gate-body">

    <div class="fa-age-gate-container">
        <span class="fa-age-gate-icon" role="img" aria-label="<?php esc_attr_e( 'Warning', 'faery-age-gate' ); ?>">🔞</span>
        
        <h1 class="fa-age-gate-title"><?php echo esc_html( $options['title'] ); ?></h1>
        
        <p class="fa-age-gate-subtitle">
            <?php echo esc_html( $options['subtitle'] ); ?>
        </p>

        <div class="fa-age-gate-warning">
            <p class="fa-age-gate-warning-text">
                <?php echo esc_html( $options['warning'] ); ?>
            </p>
        </div>

        <div class="fa-age-gate-buttons">
            <!-- Elmúltam 18 gomb -->
            <form method="post" action="">
                <input type="hidden" name="fa_age_gate_nonce" value="<?php echo esc_attr( $nonce ); ?>">
                <input type="hidden" name="fa_age_gate_action" value="confirm">
                <input type="hidden" name="fa_redirect_url" value="<?php echo esc_url( $current_url ); ?>">
                <button type="submit" class="fa-age-gate-btn fa-age-gate-btn-confirm">
                    ✓ <?php echo esc_html( $options['btn_confirm'] ); ?>
                </button>
            </form>

            <!-- Nem múltam el 18 gomb -->
            <form method="post" action="">
                <input type="hidden" name="fa_age_gate_nonce" value="<?php echo esc_attr( $nonce ); ?>">
                <input type="hidden" name="fa_age_gate_action" value="deny">
                <button type="submit" class="fa-age-gate-btn fa-age-gate-btn-deny">
                    ✗ <?php echo esc_html( $options['btn_deny'] ); ?>
                </button>
            </form>
        </div>

        <div class="fa-age-gate-footer">
            <p class="fa-age-gate-footer-text">
                <?php echo esc_html( sprintf( $options['footer_text'], $options['cookie_days'] ) ); ?><br>
                <span class="fa-age-gate-site-name"><?php bloginfo( 'name' ); ?></span>
            </p>
        </div>
    </div>

    <?php wp_footer(); ?>
</body>
</html>
