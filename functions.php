<?php
/**
 * AgroTracer Theme Functions
 *
 * @package AgroTracer
 * @version 3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'AGROTRACER_VERSION' ) ) {
    define( 'AGROTRACER_VERSION', '3.3.0' );
}
if ( ! defined( 'AGROTRACER_THEME_VERSION' ) ) {
    define( 'AGROTRACER_THEME_VERSION', '3.3.0' );
}
if ( ! defined( 'AGROTRACER_CONTACT_EMAIL' ) ) {
    define( 'AGROTRACER_CONTACT_EMAIL', 'agrotracer21@gmail.com' );
}
if ( ! defined( 'AGROTRACER_GITHUB_URL' ) ) {
    define( 'AGROTRACER_GITHUB_URL', 'https://github.com/GrupoWinners' );
}
if ( ! defined( 'AGROTRACER_DEMO_TOKEN' ) ) {
    define( 'AGROTRACER_DEMO_TOKEN', 'gBd5XbOb9xZcP7g_OBp2ZiJrZhIlJMgjAGu9Sn_JLsw' );
}

/**
 * Theme setup.
 */
function agrotracer_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'agrotracer_setup' );

/**
 * Enqueue fonts, styles and scripts.
 */
function agrotracer_enqueue_assets() {
    wp_enqueue_style(
        'agrotracer-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;600;700;800&display=swap',
        array(),
        null
    );

    wp_enqueue_style( 'agrotracer-style', get_stylesheet_uri(), array(), AGROTRACER_THEME_VERSION );

    wp_enqueue_style(
        'agrotracer-custom',
        get_template_directory_uri() . '/assets/css/agrotracer.css',
        array( 'agrotracer-style' ),
        AGROTRACER_THEME_VERSION
    );

    wp_enqueue_script(
        'agrotracer-main',
        get_template_directory_uri() . '/assets/js/agrotracer.js',
        array(),
        AGROTRACER_THEME_VERSION,
        true
    );

    wp_localize_script( 'agrotracer-main', 'agrotracerData', array(
        'loginUrl'  => wp_login_url(),
        'siteUrl'   => home_url( '/' ),
        'appUrl'    => home_url( '/agrotracer/' ),
        'certUrl'   => home_url( '/certificado/' ),
        'demoToken' => AGROTRACER_DEMO_TOKEN,
        'themeUrl'  => get_template_directory_uri(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'agrotracer_enqueue_assets' );

/**
 * Document title for the landing page.
 */
add_filter( 'pre_get_document_title', function ( $title ) {
    if ( is_front_page() ) {
        return 'AgroTracer | Rastreabilidade Pecuária e Gestão Versionada de Pegada de Carbono';
    }
    return $title;
} );

/**
 * Meta description (SEO).
 */
add_action( 'wp_head', function () {
    if ( is_front_page() ) {
        echo '<meta name="description" content="' . esc_attr( 'AgroTracer: rastreabilidade pecuária declarada, estimativa versionada de pegada de carbono (kg CO2e/kg carcaça) e certificados digitais com QR Code e hash SHA-256, em conformidade com a LGPD.' ) . '">' . "\n";
    }
}, 1 );

/* ==========================================================================
   Icon library (inline SVG, trusted static markup)
   ========================================================================== */

/**
 * Returns an inline SVG icon.
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 * @return string
 */
function agrotracer_icon( $name, $size = 20 ) {
    static $paths = array(
        'arrow'          => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
        'login'          => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>',
        'play'           => '<circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>',
        'shield'         => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'lock'           => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'check'          => '<polyline points="20 6 9 17 4 12"/>',
        'check-circle'   => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        'file-plus'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/>',
        'calendar'       => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'calendar-check' => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/>',
        'home'           => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'clock'          => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'leaf'           => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'qr'             => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/>',
        'copy'           => '<rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'users'          => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user'           => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'briefcase'      => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'globe'          => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'search'         => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'mail'           => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'send'           => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
        'map'            => '<polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/>',
        'scale'          => '<path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>',
        'database'       => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/>',
        'key'            => '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>',
        'info'           => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
        'alert'          => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
        'external'       => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
        'github'         => '<path d="M12 .5C5.73.5.5 5.73.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56v-1.97c-3.2.7-3.87-1.54-3.87-1.54-.52-1.33-1.28-1.69-1.28-1.69-1.04-.71.08-.7.08-.7 1.15.08 1.76 1.18 1.76 1.18 1.03 1.76 2.69 1.25 3.35.96.1-.75.4-1.25.73-1.54-2.55-.29-5.24-1.28-5.24-5.68 0-1.25.45-2.28 1.18-3.08-.12-.29-.51-1.46.11-3.04 0 0 .97-.31 3.17 1.18a11 11 0 0 1 5.77 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.58.23 2.75.11 3.04.74.8 1.18 1.83 1.18 3.08 0 4.41-2.69 5.38-5.25 5.67.41.36.78 1.06.78 2.14v3.17c0 .31.21.68.8.56A11.51 11.51 0 0 0 23.5 12C23.5 5.73 18.27.5 12 .5z"/>',
    );

    if ( ! isset( $paths[ $name ] ) ) {
        return '';
    }

    $size = (int) $size;

    if ( 'github' === $name ) {
        return sprintf(
            '<svg class="icon icon-github" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">%2$s</svg>',
            $size,
            $paths[ $name ]
        );
    }

    return sprintf(
        '<svg class="icon icon-%3$s" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
        $size,
        $paths[ $name ],
        esc_attr( $name )
    );
}

/**
 * Echoes an inline SVG icon.
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 */
function agrotracer_the_icon( $name, $size = 20 ) {
    echo agrotracer_icon( $name, $size ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static trusted SVG.
}

/* ==========================================================================
   Contact form handler (admin-post.php)
   ========================================================================== */

/**
 * Allowed contact profiles.
 *
 * @return array<string,string>
 */
function agrotracer_contact_profiles() {
    return array(
        'produtor'    => 'Produtor Rural',
        'frigorifico' => 'Frigorífico / Cooperativa',
        'pesquisador' => 'Pesquisador / Avaliador',
    );
}

/**
 * Redirects back to the contact section with a status flag.
 *
 * @param string $status Status key.
 */
function agrotracer_contact_redirect( $status ) {
    $url = add_query_arg( 'contato', $status, home_url( '/' ) ) . '#contato';
    wp_safe_redirect( $url );
    exit;
}

/**
 * Processes the institutional contact form and forwards it via wp_mail().
 */
function agrotracer_handle_contact() {
    $nonce = isset( $_POST['agrotracer_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['agrotracer_contact_nonce'] ) ) : '';
    if ( ! wp_verify_nonce( $nonce, 'agrotracer_contact' ) ) {
        agrotracer_contact_redirect( 'erro' );
    }

    // Honeypot: bots fill hidden fields. Pretend success, send nothing.
    if ( ! empty( $_POST['website'] ) ) {
        agrotracer_contact_redirect( 'sucesso' );
    }

    $profiles = agrotracer_contact_profiles();
    $nome     = isset( $_POST['nome'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['nome'] ) ), 0, 120 ) : '';
    $email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $perfil   = isset( $_POST['perfil'] ) ? sanitize_key( wp_unslash( $_POST['perfil'] ) ) : '';
    $mensagem = isset( $_POST['mensagem'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['mensagem'] ) ), 0, 5000 ) : '';
    $consent  = ! empty( $_POST['consentimento'] );

    if ( '' === $nome || ! is_email( $email ) || ! isset( $profiles[ $perfil ] ) || mb_strlen( $mensagem ) < 10 || ! $consent ) {
        agrotracer_contact_redirect( 'invalido' );
    }

    // Basic rate limit: 1 message per minute per IP (IP stored only as hash).
    $ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
    $rate_key = 'agt_contact_' . md5( $ip . wp_salt( 'nonce' ) );
    if ( get_transient( $rate_key ) ) {
        agrotracer_contact_redirect( 'aguarde' );
    }

    $subject = sprintf( '[AgroTracer] Novo contato: %s (%s)', $nome, $profiles[ $perfil ] );
    $body    = implode( "\n", array(
        'Nova mensagem recebida pelo formulário institucional AgroTracer.',
        '',
        'Nome: ' . $nome,
        'E-mail: ' . $email,
        'Perfil: ' . $profiles[ $perfil ],
        'Consentimento LGPD: Sim',
        'Data: ' . wp_date( 'd/m/Y H:i' ),
        '',
        'Mensagem:',
        $mensagem,
    ) );
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $nome . ' <' . $email . '>',
    );

    $sent = wp_mail( AGROTRACER_CONTACT_EMAIL, $subject, $body, $headers );

    if ( $sent ) {
        set_transient( $rate_key, 1, MINUTE_IN_SECONDS );
    }

    agrotracer_contact_redirect( $sent ? 'sucesso' : 'erro' );
}
add_action( 'admin_post_nopriv_agrotracer_contact', 'agrotracer_handle_contact' );
add_action( 'admin_post_agrotracer_contact', 'agrotracer_handle_contact' );
