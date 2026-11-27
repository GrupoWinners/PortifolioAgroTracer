<?php
/**
 * AgroTracer Theme Header
 *
 * @package AgroTracer
 * @version 3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$agrotracer_nav = array(
    '#inicio'            => 'Início',
    '#funcionalidades'   => 'Funcionalidades',
    '#pegada-de-carbono' => 'Pegada de Carbono',
    '#certificacao'      => 'Certificação',
    '#sobre-nos'         => 'Sobre Nós / Equipe',
    '#contato'           => 'Contato',
);

$agt_app_url = home_url( '/agrotracer/' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/favicon.png' ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content">Pular para o conteúdo</a>

<header id="site-header" class="site-header">
    <div class="header-container">

        <a href="<?php echo esc_url( home_url( '/#inicio' ) ); ?>" class="header-logo" aria-label="AgroTracer - Página inicial">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-horizontal.png' ); ?>"
                 alt="AgroTracer"
                 class="logo-img"
                 width="254"
                 height="40">
        </a>

        <nav class="header-nav" aria-label="Navegação principal">
            <ul class="nav-list">
                <?php foreach ( $agrotracer_nav as $href => $label ) : ?>
                    <li><a href="<?php echo esc_attr( $href ); ?>" class="nav-link<?php echo '#inicio' === $href ? ' active' : ''; ?>"><?php echo esc_html( $label ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="<?php echo esc_url( $agt_app_url ); ?>" class="btn btn-primary-header" id="btn-header-login">
                <span>Acessar Plataforma</span>
                <?php agrotracer_the_icon( 'login', 18 ); ?>
            </a>
            <button type="button" class="mobile-menu-toggle" id="mobile-toggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="mobile-drawer">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </div>

    <div class="mobile-nav-drawer" id="mobile-drawer">
        <ul class="mobile-nav-list">
            <?php foreach ( $agrotracer_nav as $href => $label ) : ?>
                <li><a href="<?php echo esc_attr( $href ); ?>" class="mobile-nav-link"><?php echo esc_html( $label ); ?></a></li>
            <?php endforeach; ?>
            <li class="mobile-cta-item">
                <a href="<?php echo esc_url( $agt_app_url ); ?>" class="btn btn-primary-header btn-block">Acessar Plataforma</a>
            </li>
        </ul>
    </div>
</header>
