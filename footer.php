<?php
/**
 * AgroTracer Theme Footer
 *
 * @package AgroTracer
 * @version 3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$agt_app_url = home_url( '/agrotracer/' );
?>

<footer id="site-footer" class="site-footer">
    <div class="footer-container">

        <div class="footer-main-row">
            <div class="footer-col footer-brand-col">
                <a href="#inicio" class="footer-logo-link" aria-label="AgroTracer - Voltar ao início">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-horizontal.png' ); ?>"
                         alt="AgroTracer"
                         class="footer-logo-img"
                         width="229"
                         height="36"
                         loading="lazy">
                </a>
                <p class="footer-tagline">
                    Plataforma web desktop de Rastreabilidade Pecuária Declarada e Estimativa Versionada de Pegada de Carbono, com certificados digitais verificáveis por QR Code e hash SHA-256.
                </p>
                <span class="footer-legal-badge"><span class="badge-indicator"></span>Privacidade conforme a LGPD (Lei nº 13.709/2018)</span>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading">Navegação</h2>
                <ul class="footer-menu">
                    <li><a href="#inicio">Início</a></li>
                    <li><a href="#funcionalidades">Funcionalidades</a></li>
                    <li><a href="#pegada-de-carbono">Pegada de Carbono</a></li>
                    <li><a href="#certificacao">Certificação</a></li>
                    <li><a href="#sobre-nos">Sobre Nós / Equipe</a></li>
                    <li><a href="#contato">Contato</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading">Contato</h2>
                <ul class="footer-menu footer-contact-list">
                    <li>
                        <a href="mailto:<?php echo esc_attr( AGROTRACER_CONTACT_EMAIL ); ?>">
                            <?php agrotracer_the_icon( 'mail', 16 ); ?><?php echo esc_html( AGROTRACER_CONTACT_EMAIL ); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url( AGROTRACER_GITHUB_URL ); ?>" target="_blank" rel="noopener noreferrer">
                            <?php agrotracer_the_icon( 'github', 16 ); ?>github.com/GrupoWinners
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-heading">Acesso ao Sistema</h2>
                <p class="footer-subtext">Produtores rurais, frigoríficos parceiros e avaliadores credenciados.</p>
                <a href="<?php echo esc_url( $agt_app_url ); ?>" class="btn btn-footer-cta">
                    <?php agrotracer_the_icon( 'login', 18 ); ?><span>Acessar Plataforma</span>
                </a>
            </div>
        </div>

        <div class="footer-bottom-bar">
            <p class="footer-compliance">
                <?php agrotracer_the_icon( 'info', 16 ); ?>
                <span>Estimativas calculadas com base em parâmetros versionados. Consulta pública em conformidade com a LGPD: apenas dados autorizados (allowlist) são exibidos, sem CPF/CNPJ.</span>
            </p>
            <p class="footer-copyright">&copy; 2026 AgroTracer &mdash; Desenvolvido pela equipe GrupoWinners. Todos os direitos reservados.</p>
        </div>

    </div>
</footer>

<div id="agrotracer-toast" class="agrotracer-toast" role="status" aria-live="polite">
    <?php agrotracer_the_icon( 'check', 18 ); ?>
    <span id="toast-message"></span>
</div>

<?php wp_footer(); ?>
</body>
</html>
