<?php
/**
 * Front Page Template - Landing Page AgroTracer
 *
 * @package AgroTracer
 * @version 3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$agt_theme_uri = get_template_directory_uri();
$agt_app_url   = home_url( '/agrotracer/' );
$agt_cert_url  = add_query_arg( 'token', AGROTRACER_DEMO_TOKEN, home_url( '/certificado/' ) );
$agt_full_hash = '8f4e2c9a1b73fe89d0124567acbdff013489eeba56789012345678abcdef9a1b';

// Contact form feedback (set by agrotracer_handle_contact redirect).
$agt_contact_status   = isset( $_GET['contato'] ) ? sanitize_key( wp_unslash( $_GET['contato'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only UI flag.
$agt_contact_messages = array(
    'sucesso'  => array( 'success', 'Mensagem enviada com sucesso! A equipe AgroTracer responderá pelo e-mail informado.' ),
    'invalido' => array( 'error', 'Verifique os campos: nome, e-mail válido, perfil, mensagem (mínimo de 10 caracteres) e consentimento LGPD são obrigatórios.' ),
    'aguarde'  => array( 'error', 'Você enviou uma mensagem há poucos instantes. Aguarde 1 minuto antes de tentar novamente.' ),
    'erro'     => array( 'error', 'Não foi possível enviar sua mensagem agora. Escreva diretamente para ' . AGROTRACER_CONTACT_EMAIL . '.' ),
);
?>

<main id="main-content" class="landing-main">

    <!-- ==================================================================
         1. HERO (Full-Bleed Cinematográfico Estilo Sankhya)
         ================================================================== -->
    <section id="inicio" class="hero-section" aria-labelledby="hero-title">
        <div class="hero-media-backdrop">
            <img src="<?php echo esc_url( $agt_theme_uri . '/assets/images/hero-farm.jpg' ); ?>"
                 alt="Produtor rural em fazenda de gado de corte com rebanho em pastagem verde"
                 class="hero-img"
                 fetchpriority="high">
            <div class="hero-gradient-overlay"></div>
        </div>

        <div class="hero-container">
            <div class="hero-content">
                <span class="hero-badge"><span class="badge-dot"></span>Plataforma de Gestão &amp; Rastreabilidade &bull; AgroTracer ERP</span>

                <h1 id="hero-title" class="hero-headline">
                    Rastreabilidade Pecuária e Gestão de Carbono:
                    <span class="highlight-text">Do Campo à Mesa com Transparência.</span>
                </h1>

                <p class="hero-subheadline">
                    Centralize o histórico produtivo dos seus lotes em um <strong>ERP 100% web</strong>, elimine planilhas soltas e emita Certificados Digitais de Rastreabilidade com estimativa de carbono versionada e verificação instantânea por QR Code.
                </p>

                <div class="hero-actions">
                    <a href="<?php echo esc_url( $agt_app_url ); ?>" class="btn btn-hero-primary" id="btn-hero-start">
                        <span>Começar Agora</span><?php agrotracer_the_icon( 'arrow', 20 ); ?>
                    </a>
                    <a href="#erp-showcase" class="btn btn-hero-secondary" id="btn-hero-learn">
                        <span>Ver Como Funciona</span><?php agrotracer_the_icon( 'play', 20 ); ?>
                    </a>
                </div>

                <ul class="hero-security-indicators">
                    <li class="indicator-item"><?php agrotracer_the_icon( 'shield', 18 ); ?>Consulta pública conforme a LGPD</li>
                    <li class="indicator-item"><?php agrotracer_the_icon( 'lock', 18 ); ?>Snapshot SHA-256 imutável</li>
                    <li class="indicator-item"><?php agrotracer_the_icon( 'database', 18 ); ?>Parâmetros versionados</li>
                </ul>
            </div>
        </div>
    </section>


    <!-- ==================================================================
         2. CERTIFICADO DIGITAL (2 colunas 50/50 — Estrutura Original Preservada)
         ================================================================== -->
    <section id="certificacao" class="section section-certificate" aria-labelledby="certificacao-title">
        <div class="container">
            <div class="certificate-grid">

                <div class="certificate-copy-col">
                    <span class="section-pill"><?php agrotracer_the_icon( 'check-circle', 16 ); ?>Garantia de Origem &amp; Emissões</span>

                    <h2 id="certificacao-title" class="section-title">O Seu Certificado de Rastreabilidade Digital.</h2>

                    <p class="section-text">
                        Organize a rastreabilidade produtiva declarada do seu lote em uma linha do tempo auditável. Gere relatórios em PDF com fingerprint criptográfico (SHA-256) e QR Code público para comprovar o histórico de manejo aos frigoríficos, cooperativas e consumidores.
                    </p>

                    <ul class="certificate-feature-list">
                        <li class="feature-bullet">
                            <span class="bullet-icon"><?php agrotracer_the_icon( 'check', 18 ); ?></span>
                            <div class="bullet-content">
                                <strong>Allowlist LGPD estrita</strong>
                                <span>Somente dados públicos do lote são exibidos &mdash; sem CPF, CNPJ ou dados pessoais do produtor.</span>
                            </div>
                        </li>
                        <li class="feature-bullet">
                            <span class="bullet-icon"><?php agrotracer_the_icon( 'check', 18 ); ?></span>
                            <div class="bullet-content">
                                <strong>Snapshot imutável</strong>
                                <span>Fingerprint <code class="inline-code">snapshot_sha256</code> gerado no momento da emissão do PDF.</span>
                            </div>
                        </li>
                        <li class="feature-bullet">
                            <span class="bullet-icon"><?php agrotracer_the_icon( 'check', 18 ); ?></span>
                            <div class="bullet-content">
                                <strong>Verificação por QR Code</strong>
                                <span>Qualquer elo da cadeia valida o certificado pela câmera do smartphone.</span>
                            </div>
                        </li>
                    </ul>

                    <div class="certificate-cta-row">
                        <a href="<?php echo esc_url( $agt_app_url ); ?>" class="btn btn-forest-primary" id="btn-emitir-certificado">
                            <?php agrotracer_the_icon( 'file-plus', 20 ); ?><span>Emitir Meu Primeiro Certificado</span>
                        </a>
                        <a href="<?php echo esc_url( $agt_cert_url ); ?>" class="btn btn-forest-ghost" id="btn-ver-certificado-real">
                            <?php agrotracer_the_icon( 'qr', 18 ); ?><span>Ver Certificado Público Real</span>
                        </a>
                    </div>
                </div>

                <div class="certificate-mockup-col">
                    <div class="cert-stage">
                        <article class="cert-pass-card" aria-label="Exemplo de Certificado de Rastreabilidade AgroTracer">

                            <header class="cert-header">
                                <img src="<?php echo esc_url( $agt_theme_uri . '/assets/images/logo-horizontal.png' ); ?>"
                                     alt="AgroTracer"
                                     class="cert-logo-img"
                                     width="191"
                                     height="30"
                                     loading="lazy">
                                <span class="cert-status-badge"><span class="status-indicator"></span>STATUS: VÁLIDO</span>
                            </header>

                            <div class="cert-subhead">
                                <span class="cert-doc-type">Certificado de Rastreabilidade &amp; Carbono</span>
                                <span class="cert-doc-subtitle">Origem pecuária declarada &bull; Dados públicos (Allowlist LGPD)</span>
                            </div>

                            <div class="cert-data-list">
                                <div class="cert-data-row">
                                    <span class="cert-field-icon"><?php agrotracer_the_icon( 'calendar', 18 ); ?></span>
                                    <div class="cert-field-content">
                                        <span class="field-label">Código do Lote</span>
                                        <span class="field-value mono">LT-2026-001</span>
                                    </div>
                                </div>
                                <div class="cert-data-row">
                                    <span class="cert-field-icon"><?php agrotracer_the_icon( 'home', 18 ); ?></span>
                                    <div class="cert-field-content">
                                        <span class="field-label">Fazenda / Local</span>
                                        <span class="field-value">Fazenda Modelo &ndash; Campo Grande/MS</span>
                                    </div>
                                </div>
                                <div class="cert-data-row">
                                    <span class="cert-field-icon"><?php agrotracer_the_icon( 'clock', 18 ); ?></span>
                                    <div class="cert-field-content">
                                        <span class="field-label">Data de Abate / Fechamento</span>
                                        <span class="field-value">20/08/2026</span>
                                    </div>
                                </div>
                            </div>

                            <div class="cert-emission-box">
                                <span class="emission-header"><?php agrotracer_the_icon( 'leaf', 16 ); ?>Estimativa de Emissões do Lote</span>
                                <div class="emission-metrics">
                                    <div class="metric-item">
                                        <span class="metric-label">Emissão Estimada Total</span>
                                        <span class="metric-value">13.650,000</span>
                                        <span class="metric-unit">kg CO<sub>2</sub>e</span>
                                    </div>
                                    <div class="metric-item">
                                        <span class="metric-label">Intensidade</span>
                                        <span class="metric-value text-emerald">0,954</span>
                                        <span class="metric-unit">kg CO<sub>2</sub>e / kg carcaça</span>
                                    </div>
                                </div>
                                <p class="emission-method"><strong>Método:</strong> CARBONENGINE-MVP-1.0 (Parâmetros Versionados)</p>
                                <p class="emission-method"><strong>Fonte:</strong> Didático/Sintético (demonstração)</p>
                            </div>

                            <footer class="cert-footer">
                                <div class="qr-container">
                                    <img src="<?php echo esc_url( $agt_theme_uri . '/assets/images/qr-code-lt2026001.png' ); ?>"
                                         alt="QR Code de verificação pública do lote LT-2026-001"
                                         class="cert-qr-img"
                                         width="132"
                                         height="132"
                                         loading="lazy">
                                    <span class="qr-caption">Aponte a câmera para consultar</span>
                                </div>
                                <div class="cert-hash-box">
                                    <span class="hash-header"><?php agrotracer_the_icon( 'lock', 14 ); ?>Snapshot SHA-256</span>
                                    <div class="hash-value-row">
                                        <code class="hash-code" id="sample-sha-hash" data-full-hash="<?php echo esc_attr( $agt_full_hash ); ?>" title="<?php echo esc_attr( $agt_full_hash ); ?>">8f4e...9a1b</code>
                                        <button type="button" class="btn-copy-hash" id="btn-copy-hash" aria-label="Copiar hash SHA-256 completo">
                                            <?php agrotracer_the_icon( 'copy', 14 ); ?><span class="copy-text">Copiar</span>
                                        </button>
                                    </div>
                                </div>
                            </footer>
                        </article>
                    </div>

                    <p class="mockup-caption-text">
                        Certificado ilustrativo com dados de demonstração. Os certificados reais exibem somente os campos autorizados pela allowlist LGPD.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- ==================================================================
         2.5. VITRINE VISUAL DO ERP (Estilo Sankhya: UI Limpa + Card Escuro)
         ================================================================== -->
    <section id="erp-showcase" class="section section-sankhya-showcase" aria-labelledby="showcase-title">
        <div class="container">
            <div class="sankhya-showcase-grid">

                <!-- Left (70%): Clean, light graphic dashboard mockup of the ERP -->
                <div class="sankhya-ui-canvas" aria-label="Painel Gerencial AgroTracer ERP">
                    <div class="ui-topbar">
                        <div class="ui-search-pill">
                            <?php agrotracer_the_icon( 'search', 16 ); ?>
                            <span>Buscar propriedades, lotes ou certificados...</span>
                        </div>
                        <div class="ui-user-chip">
                            <span class="ui-status-dot"></span>
                            <strong>Fazenda Santa Fé &bull; MS</strong>
                        </div>
                    </div>

                    <div class="ui-main-bento">
                        <!-- Col 1: Operação em Tempo Real -->
                        <div class="ui-widget">
                            <span class="ui-widget-title">Minha Gestão Pecuária</span>
                            <div class="ui-stat-row">
                                <span class="ui-icon-badge badge-green"><?php agrotracer_the_icon( 'home', 16 ); ?></span>
                                <div class="ui-stat-info">
                                    <strong>Propriedades Ativas</strong>
                                    <span>CAR validado e georreferenciado</span>
                                </div>
                                <span class="ui-stat-badge">100%</span>
                            </div>
                            <div class="ui-stat-row">
                                <span class="ui-icon-badge badge-emerald"><?php agrotracer_the_icon( 'calendar-check', 16 ); ?></span>
                                <div class="ui-stat-info">
                                    <strong>Manejo Nutricional</strong>
                                    <span>Períodos contínuos sem sobreposição</span>
                                </div>
                                <span class="ui-stat-badge">Ativo</span>
                            </div>
                            <div class="ui-stat-row">
                                <span class="ui-icon-badge badge-dark"><?php agrotracer_the_icon( 'qr', 16 ); ?></span>
                                <div class="ui-stat-info">
                                    <strong>Certificados Emitidos</strong>
                                    <span>Papel timbrado A4 + QR Code</span>
                                </div>
                                <span class="ui-stat-badge">Verificado</span>
                            </div>
                        </div>

                        <!-- Col 2: Gráfico Limpo de Emissões / Intensidade por Ciclo -->
                        <div class="ui-widget ui-chart-widget">
                            <div class="ui-chart-header">
                                <span class="ui-widget-title">Evolução da Intensidade de Carbono</span>
                                <span class="ui-period-pill">Ciclo 2026</span>
                            </div>
                            <div class="ui-bars-stage" aria-hidden="true">
                                <div class="ui-bar-col"><span class="bar-fill" style="height: 55%"></span><small>Cria</small></div>
                                <div class="ui-bar-col"><span class="bar-fill" style="height: 75%"></span><small>Recria</small></div>
                                <div class="ui-bar-col"><span class="bar-fill" style="height: 62%"></span><small>Pasto</small></div>
                                <div class="ui-bar-col"><span class="bar-fill" style="height: 85%"></span><small>Suplem.</small></div>
                                <div class="ui-bar-col"><span class="bar-fill bar-highlight" style="height: 45%"></span><small>Abate</small></div>
                            </div>
                        </div>

                        <!-- Row 2 KPIs -->
                        <div class="ui-kpi-strip">
                            <div class="ui-kpi-tile">
                                <span class="tile-tag">Rastreabilidade</span>
                                <strong class="tile-number">+100%</strong>
                                <span class="tile-desc">Histórico de lotes auditável sem planilhas</span>
                            </div>
                            <div class="ui-kpi-tile">
                                <span class="tile-tag">Intensidade Média</span>
                                <strong class="tile-number">0,954</strong>
                                <span class="tile-desc">kg CO₂e / kg de carcaça no fechamento</span>
                            </div>
                            <div class="ui-kpi-tile">
                                <span class="tile-tag">Conformidade</span>
                                <strong class="tile-number">LGPD</strong>
                                <span class="tile-desc">Consulta pública protegida por allowlist</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right (30%): Sankhya-style Dark Slate Action Card -->
                <aside class="sankhya-dark-cta-card">
                    <span class="dark-card-dash" aria-hidden="true"></span>
                    <h2 id="showcase-title" class="dark-card-title">NAVEGUE PELO ERP AGROTRACER AGORA</h2>
                    <p class="dark-card-text">
                        Navegue pelas telas do sistema e conheça de forma prática os recursos que simplificam o controle de fazendas, lotes, manejo nutricional e emissão de certificados digitais.
                    </p>
                    <a href="<?php echo esc_url( $agt_app_url ); ?>" class="btn btn-sankhya-green">
                        <span>ACESSAR O ERP AGORA</span>
                        <?php agrotracer_the_icon( 'arrow', 18 ); ?>
                    </a>
                </aside>

            </div>
        </div>
    </section>


    <!-- ==================================================================
         3. FUNCIONALIDADES (3 cards distintos, equal height — Estrutura Original)
         ================================================================== -->
    <section id="funcionalidades" class="section section-features" aria-labelledby="funcionalidades-title">
        <div class="container">
            <div class="section-header-center">
                <span class="section-pill"><?php agrotracer_the_icon( 'database', 16 ); ?>Arquitetura de Dados &amp; Rastreabilidade</span>
                <h2 id="funcionalidades-title" class="section-title">Rastreabilidade Sólida da Fazenda ao Consumidor Final</h2>
                <p class="section-subtitle">Módulos integrados para registrar a realidade do campo com integridade temporal, gerar estimativas auditáveis e comprovar a origem do lote.</p>
            </div>

            <div class="features-grid">

                <article class="feature-card" id="func-gestao">
                    <span class="feature-icon-wrapper"><?php agrotracer_the_icon( 'map', 30 ); ?></span>
                    <h3 class="feature-card-title">Gestão de Fazendas e Lotes</h3>
                    <p class="feature-card-text">
                        Controle de fazendas e talhões, vínculo temporal de animais ao lote (<code class="inline-code">lote_animais</code>) e linha do tempo completa de movimentações.
                    </p>
                    <div class="feature-card-footer">
                        <button type="button" class="btn btn-card-secondary" data-modal="modal-gestao">
                            <span>Conhecer Gestão</span><?php agrotracer_the_icon( 'arrow', 16 ); ?>
                        </button>
                    </div>
                </article>

                <article class="feature-card" id="func-manejo">
                    <span class="feature-icon-wrapper"><?php agrotracer_the_icon( 'calendar-check', 30 ); ?></span>
                    <h3 class="feature-card-title">Manejo Nutricional Sem Sobreposição</h3>
                    <p class="feature-card-text">
                        Registro estruturado de dietas e períodos produtivos com validação de integridade temporal: períodos sobrepostos e dupla contagem são bloqueados.
                    </p>
                    <div class="feature-card-footer">
                        <button type="button" class="btn btn-card-secondary" data-modal="modal-manejo">
                            <span>Ver Regras de Manejo</span><?php agrotracer_the_icon( 'arrow', 16 ); ?>
                        </button>
                    </div>
                </article>

                <article class="feature-card" id="func-certificacao">
                    <span class="feature-icon-wrapper"><?php agrotracer_the_icon( 'qr', 30 ); ?></span>
                    <h3 class="feature-card-title">Certificação Digital e QR Code Público</h3>
                    <p class="feature-card-text">
                        Emissão de PDF com hash criptográfico (<code class="inline-code">snapshot_sha256</code>) e consulta pública rápida, protegida pela LGPD.
                    </p>
                    <div class="feature-card-footer">
                        <a href="#consulta-publica" class="btn btn-card-secondary">
                            <span>Consultar Lote</span><?php agrotracer_the_icon( 'arrow', 16 ); ?>
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </section>


    <!-- ==================================================================
         4. PEGADA DE CARBONO NA PECUÁRIA (Estrutura Original Preservada)
         ================================================================== -->
    <section id="pegada-de-carbono" class="section section-carbon" aria-labelledby="carbono-title">
        <div class="container">
            <div class="section-header-center">
                <span class="section-pill"><?php agrotracer_the_icon( 'leaf', 16 ); ?>Ciência do Carbono</span>
                <h2 id="carbono-title" class="section-title">Pegada de Carbono na Pecuária: Transparência Científica do Manejo ao Abate</h2>
                <p class="section-subtitle">Entenda o que é o indicador de emissões em CO<sub>2</sub> equivalente (CO<sub>2</sub>e) e como transformamos o histórico nutricional do lote em métricas auditáveis.</p>
            </div>

            <div class="carbon-grid">

                <!-- Bloco A -->
                <article class="carbon-card carbon-concept">
                    <span class="carbon-block-label">Bloco A</span>
                    <h3 class="carbon-card-title">O que é a Pegada de Carbono Bovina?</h3>
                    <p class="carbon-text">
                        Na pecuária de corte, a pegada de carbono mede o total de gases de efeito estufa (expressos em quilos de CO<sub>2</sub> equivalente &mdash; kg CO<sub>2</sub>e) emitidos ao longo do ciclo produtivo do rebanho. O principal fator provém da fermentação entérica (processo digestivo natural dos ruminantes) e varia diretamente conforme o tempo de permanência, a idade do animal, a qualidade da pastagem e o tipo de dieta ou suplementação aplicada em cada período de manejo (conforme literatura técnica do IPCC e da Embrapa).
                    </p>

                    <h4 class="carbon-factors-title">Variáveis que influenciam a emissão</h4>
                    <ul class="carbon-factors">
                        <li>Fermentação entérica</li>
                        <li>Tempo de permanência</li>
                        <li>Idade do animal</li>
                        <li>Qualidade da pastagem</li>
                        <li>Dieta e suplementação</li>
                    </ul>

                    <div class="carbon-unit-box">
                        <strong>CO<sub>2</sub>e</strong>
                        <span>Unidade comum que converte diferentes gases de efeito estufa, como o metano (CH<sub>4</sub>), em uma métrica equivalente ao dióxido de carbono.</span>
                    </div>
                </article>

                <!-- Bloco B -->
                <article class="carbon-card carbon-steps">
                    <span class="carbon-block-label">Bloco B</span>
                    <h3 class="carbon-card-title">Como o Motor AgroTracer Calcula</h3>

                    <ol class="steps-list">
                        <li class="step-item">
                            <span class="step-number" aria-hidden="true">1</span>
                            <div class="step-body">
                                <h4 class="step-title"><?php agrotracer_the_icon( 'calendar-check', 18 ); ?>Períodos e Dieta</h4>
                                <p>Contabilizamos os dias inclusivos de cada manejo nutricional multiplicados pelo número de cabeças e pelos fatores ajustados de dieta, idade e pastagem.</p>
                            </div>
                        </li>
                        <li class="step-item">
                            <span class="step-number" aria-hidden="true">2</span>
                            <div class="step-body">
                                <h4 class="step-title"><?php agrotracer_the_icon( 'scale', 18 ); ?>Emissão Total e Intensidade</h4>
                                <p>Somamos a emissão total do lote (kg CO<sub>2</sub>e) e dividimos pelo peso total de carcaça obtido no fechamento/abate, gerando o indicador essencial para o mercado: a <strong>Intensidade de Carbono (kg CO<sub>2</sub>e / kg de carcaça)</strong>.</p>
                            </div>
                        </li>
                        <li class="step-item">
                            <span class="step-number" aria-hidden="true">3</span>
                            <div class="step-body">
                                <h4 class="step-title"><?php agrotracer_the_icon( 'lock', 18 ); ?>Parâmetros Versionados e Imutáveis</h4>
                                <p>Todo cálculo fica vinculado a um conjunto de parâmetros versionado (<code class="inline-code">parametro_set</code>) e identificado por tipo de fonte (Didático/Sintético para demonstração ou Referenciado), gravado de forma imutável no snapshot do certificado.</p>
                            </div>
                        </li>
                    </ol>
                </article>
            </div>

            <div class="carbon-formula-panel">
                <div class="formula-col">
                    <span class="formula-label">Fórmulas do motor (CARBONENGINE-MVP-1.0)</span>
                    <p class="formula-line"><span class="formula-term">Emissão do período</span> = dias inclusivos &times; nº de cabeças &times; fator diário ajustado <small>(dieta &middot; idade &middot; pastagem)</small></p>
                    <p class="formula-line"><span class="formula-term">Intensidade</span> = &Sigma; emissões do lote (kg CO<sub>2</sub>e) &divide; peso total de carcaça (kg)</p>
                </div>
                <div class="formula-example">
                    <span class="formula-label">Exemplo &bull; Lote LT-2026-001 (Didático/Sintético)</span>
                    <p class="example-calc">13.650,000 kg CO<sub>2</sub>e &divide; 14.308 kg carcaça</p>
                    <p class="example-result">&asymp; 0,954 <small>kg CO<sub>2</sub>e / kg carcaça</small></p>
                </div>
            </div>

            <p class="carbon-disclaimer">
                <?php agrotracer_the_icon( 'info', 16 ); ?>
                Os valores são estimativas calculadas a partir de dados declarados pelo produtor e de parâmetros versionados. Não substituem inventários de emissões verificados por terceira parte.
            </p>
        </div>
    </section>


    <!-- ==================================================================
         5. PERFIS ATENDIDOS (Estrutura Original Preservada)
         ================================================================== -->
    <section id="perfis" class="section section-social-proof" aria-labelledby="perfis-title">
        <div class="container">
            <div class="section-header-center">
                <span class="section-pill"><?php agrotracer_the_icon( 'users', 16 ); ?>Cadeia Integrada</span>
                <h2 id="perfis-title" class="section-title">Construído para Toda a Cadeia Produtiva</h2>
                <p class="section-subtitle">Casos de uso de cada elo da cadeia: da cria, recria e engorda ao frigorífico e ao comprador final.</p>
            </div>

            <div class="social-proof-grid">
                <article class="testimonial-card">
                    <span class="quote-mark" aria-hidden="true">&ldquo;</span>
                    <p class="testimonial-quote">Organizo o manejo nutricional e o vínculo de animais por lote em um só lugar, valorizando meu rebanho na hora da venda.</p>
                    <div class="testimonial-author">
                        <span class="author-avatar avatar-producer"><?php agrotracer_the_icon( 'user', 22 ); ?></span>
                        <div class="author-details">
                            <span class="author-role">Produtores e Fazendas de Corte</span>
                            <span class="author-tag">Produtor Rural / Cooperado</span>
                        </div>
                    </div>
                </article>

                <article class="testimonial-card">
                    <span class="quote-mark" aria-hidden="true">&ldquo;</span>
                    <p class="testimonial-quote">Recebo lotes prontos para abate com histórico estruturado, fechamento validado e certificado emitido sem retrabalho em planilhas.</p>
                    <div class="testimonial-author">
                        <span class="author-avatar avatar-industry"><?php agrotracer_the_icon( 'briefcase', 22 ); ?></span>
                        <div class="author-details">
                            <span class="author-role">Frigoríficos e Cooperativas</span>
                            <span class="author-tag">Operador de Frigorífico / Cooperativa</span>
                        </div>
                    </div>
                </article>

                <article class="testimonial-card">
                    <span class="quote-mark" aria-hidden="true">&ldquo;</span>
                    <p class="testimonial-quote">Pelo QR Code, acesso instantaneamente a origem declarada, a data de abate e a intensidade de carbono do lote com integridade garantida.</p>
                    <div class="testimonial-author">
                        <span class="author-avatar avatar-consumer"><?php agrotracer_the_icon( 'globe', 22 ); ?></span>
                        <div class="author-details">
                            <span class="author-role">Compradores e Mercado</span>
                            <span class="author-tag">Auditor / Consumidor Final</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>


    <!-- ==================================================================
         6. CONSULTA PÚBLICA (Estrutura Original + Link Direto p/ Certificado Real)
         ================================================================== -->
    <section id="consulta-publica" class="section section-public-lookup" aria-labelledby="consulta-title">
        <div class="container">
            <div class="lookup-box">
                <span class="section-pill pill-light"><?php agrotracer_the_icon( 'search', 16 ); ?>Verificação Pública &bull; Allowlist LGPD</span>
                <h2 id="consulta-title" class="lookup-title">Consulte a Autenticidade de um Lote</h2>
                <p class="lookup-text">Digite o código do lote impresso no rótulo, embalagem ou romaneio para visualizar o histórico público e a intensidade de carbono calculada.</p>

                <form class="lookup-form" id="public-lookup-form" novalidate>
                    <label for="lot-query-input" class="visually-hidden">Código do lote ou hash SHA-256</label>
                    <div class="lookup-input-group">
                        <span class="input-icon"><?php agrotracer_the_icon( 'qr', 20 ); ?></span>
                        <input type="text" id="lot-query-input" class="lookup-input" placeholder="Ex.: LT-2026-001 ou LT-2026-002" value="LT-2026-001" autocomplete="off" required>
                        <button type="submit" class="btn btn-forest-primary" id="btn-submit-lookup">
                            <?php agrotracer_the_icon( 'search', 18 ); ?><span>Consultar Certificado</span>
                        </button>
                    </div>
                    <p class="lookup-demo-note">
                        Ambiente de demonstração: lotes disponíveis para teste &mdash; <code>LT-2026-001</code> e <code>LT-2026-002</code> &bull;
                        <a href="<?php echo esc_url( $agt_cert_url ); ?>" class="lookup-real-link">Abrir Verificador Público Real &rarr;</a>
                    </p>
                </form>

                <div class="lookup-result-card" id="lookup-result-display" aria-live="polite">
                    <div class="result-badge-bar">
                        <span class="badge-tag-verified"><?php agrotracer_the_icon( 'check', 16 ); ?>REGISTRO ENCONTRADO &bull; STATUS: VÁLIDO</span>
                        <span class="badge-timestamp">Dados de demonstração (Didático/Sintético)</span>
                    </div>
                    <div class="result-grid">
                        <div class="result-item"><span class="r-label">Código do Lote</span><span class="r-val mono">LT-2026-001</span></div>
                        <div class="result-item"><span class="r-label">Origem Declarada</span><span class="r-val">Fazenda Modelo &bull; Campo Grande/MS</span></div>
                        <div class="result-item"><span class="r-label">Data de Abate / Fechamento</span><span class="r-val">20/08/2026</span></div>
                        <div class="result-item"><span class="r-label">Emissão Total Estimada</span><span class="r-val">13.650,000 kg CO2e</span></div>
                        <div class="result-item"><span class="r-label">Intensidade de Carbono</span><span class="r-val text-emerald">0,954 kg CO2e / kg carcaça</span></div>
                        <div class="result-item"><span class="r-label">Método</span><span class="r-val">CARBONENGINE-MVP-1.0 (Parâmetros Versionados)</span></div>
                    </div>
                    <div class="result-hash-footer">
                        <div class="hash-meta-info">
                            <strong>Snapshot SHA-256</strong>
                            <code><?php echo esc_html( $agt_full_hash ); ?></code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ==================================================================
         7. SOBRE NÓS / EQUIPE GRUPOWINNERS (Estrutura Original Preservada)
         ================================================================== -->
    <section id="sobre-nos" class="section section-team" aria-labelledby="equipe-title">
        <div class="container">
            <div class="section-header-center">
                <span class="section-pill"><?php agrotracer_the_icon( 'users', 16 ); ?>Sobre Nós / Equipe</span>
                <h2 id="equipe-title" class="section-title">Desenvolvido por GrupoWinners</h2>
                <p class="section-subtitle">O AgroTracer v3.0 é um projeto de engenharia de software focado em integridade relacional, segurança servidor-a-servidor (HMAC-SHA256) e transparência na cadeia produtiva pecuária.</p>
            </div>

            <ul class="team-pillars">
                <li><?php agrotracer_the_icon( 'database', 18 ); ?>Integridade relacional</li>
                <li><?php agrotracer_the_icon( 'key', 18 ); ?>Segurança servidor-a-servidor (HMAC-SHA256)</li>
                <li><?php agrotracer_the_icon( 'shield', 18 ); ?>Transparência na cadeia produtiva</li>
            </ul>

            <div class="team-grid">
                <article class="team-card">
                    <div class="team-avatar">
                        <img src="<?php echo esc_url( $agt_theme_uri . '/assets/images/team-joao-vitor.jpg?v=3.3.0' ); ?>"
                             alt="João Vitor - Product Owner &amp; Front-end Lead"
                             class="team-avatar-img"
                             width="96"
                             height="96"
                             loading="lazy">
                    </div>
                    <h3 class="team-name">João Vitor</h3>
                    <p class="team-role">Product Owner &amp; Front-end Lead</p>
                    <p class="team-desc">Visão de produto, priorização do backlog e integração WordPress &harr; API via Bridge Architecture.</p>
                    <ul class="team-tags"><li>WordPress</li><li>Bridge Architecture</li></ul>
                </article>

                <article class="team-card">
                    <div class="team-avatar">
                        <img src="<?php echo esc_url( $agt_theme_uri . '/assets/images/team-samela.jpg?v=3.3.0' ); ?>"
                             alt="Samela - Scrum Master &amp; Back-end Lead"
                             class="team-avatar-img"
                             width="96"
                             height="96"
                             loading="lazy">
                    </div>
                    <h3 class="team-name">Samela</h3>
                    <p class="team-role">Scrum Master &amp; Back-end Lead</p>
                    <p class="team-desc">Facilitação ágil, API em Python FastAPI, modelagem PostgreSQL e motor de cálculo CarbonEngine.</p>
                    <ul class="team-tags"><li>Python FastAPI</li><li>PostgreSQL</li><li>CarbonEngine</li></ul>
                </article>

                <article class="team-card">
                    <div class="team-avatar">
                        <img src="<?php echo esc_url( $agt_theme_uri . '/assets/images/team-nadiny.jpg?v=3.3.0' ); ?>"
                             alt="Nadiny - UI/UX &amp; QA Lead"
                             class="team-avatar-img"
                             width="96"
                             height="96"
                             loading="lazy">
                    </div>
                    <h3 class="team-name">Nadiny</h3>
                    <p class="team-role">UI/UX &amp; QA Lead</p>
                    <p class="team-desc">Design System AgroTracer, cenários BDD, testes e homologação das entregas.</p>
                    <ul class="team-tags"><li>Design System</li><li>BDD</li><li>Testes &amp; Homologação</li></ul>
                </article>
            </div>

            <div class="team-cta">
                <a href="<?php echo esc_url( AGROTRACER_GITHUB_URL ); ?>" class="btn btn-github" target="_blank" rel="noopener noreferrer" id="btn-github-org">
                    <?php agrotracer_the_icon( 'github', 20 ); ?>
                    <span>Conhecer Organização GrupoWinners no GitHub</span>
                    <?php agrotracer_the_icon( 'external', 16 ); ?>
                </a>
            </div>
        </div>
    </section>


    <!-- ==================================================================
         8. CONTATO (Estrutura Original Preservada)
         ================================================================== -->
    <section id="contato" class="section section-contact" aria-labelledby="contato-title">
        <div class="container">
            <div class="contact-grid">

                <div class="contact-info-col">
                    <span class="section-pill"><?php agrotracer_the_icon( 'mail', 16 ); ?>Contato</span>
                    <h2 id="contato-title" class="section-title">Fale com a Equipe AgroTracer</h2>
                    <p class="section-text">Tem dúvidas sobre a plataforma, deseja homologar sua fazenda/frigorífico ou conhecer a documentação técnica do projeto? Entre em contato pelos nossos canais oficiais:</p>

                    <div class="contact-channels">
                        <a class="contact-channel" href="mailto:<?php echo esc_attr( AGROTRACER_CONTACT_EMAIL ); ?>">
                            <span class="channel-icon"><?php agrotracer_the_icon( 'mail', 22 ); ?></span>
                            <span class="channel-text">
                                <span class="channel-label">E-mail Oficial</span>
                                <span class="channel-value"><?php echo esc_html( AGROTRACER_CONTACT_EMAIL ); ?></span>
                            </span>
                        </a>
                        <a class="contact-channel" href="<?php echo esc_url( AGROTRACER_GITHUB_URL ); ?>" target="_blank" rel="noopener noreferrer">
                            <span class="channel-icon"><?php agrotracer_the_icon( 'github', 22 ); ?></span>
                            <span class="channel-text">
                                <span class="channel-label">GitHub / Documentação</span>
                                <span class="channel-value">github.com/GrupoWinners</span>
                            </span>
                        </a>
                    </div>

                    <p class="contact-privacy-note"><?php agrotracer_the_icon( 'shield', 16 ); ?>Os dados enviados são utilizados exclusivamente para responder ao seu contato, conforme a LGPD.</p>
                </div>

                <div class="contact-form-col">
                    <div class="contact-form-card">
                        <?php if ( isset( $agt_contact_messages[ $agt_contact_status ] ) ) : ?>
                            <div class="form-notice form-notice-<?php echo esc_attr( $agt_contact_messages[ $agt_contact_status ][0] ); ?>" role="status" id="contact-notice">
                                <?php agrotracer_the_icon( 'success' === $agt_contact_messages[ $agt_contact_status ][0] ? 'check-circle' : 'alert', 18 ); ?>
                                <span><?php echo esc_html( $agt_contact_messages[ $agt_contact_status ][1] ); ?></span>
                            </div>
                        <?php endif; ?>

                        <h3 class="form-title">Formulário de Contato Institucional</h3>

                        <form class="contact-form" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                            <input type="hidden" name="action" value="agrotracer_contact">
                            <?php wp_nonce_field( 'agrotracer_contact', 'agrotracer_contact_nonce' ); ?>

                            <div class="visually-hidden" aria-hidden="true">
                                <label for="contact-website">Website</label>
                                <input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-row form-row-2">
                                <div class="form-field">
                                    <label for="contact-nome">Nome Completo <span class="req" aria-hidden="true">*</span></label>
                                    <input type="text" id="contact-nome" name="nome" maxlength="120" autocomplete="name" required>
                                </div>
                                <div class="form-field">
                                    <label for="contact-email">E-mail Corporativo/Institucional <span class="req" aria-hidden="true">*</span></label>
                                    <input type="email" id="contact-email" name="email" maxlength="160" autocomplete="email" required>
                                </div>
                            </div>

                            <div class="form-field">
                                <label for="contact-perfil">Perfil <span class="req" aria-hidden="true">*</span></label>
                                <select id="contact-perfil" name="perfil" required>
                                    <option value="" disabled selected>Selecione seu perfil</option>
                                    <?php foreach ( agrotracer_contact_profiles() as $agt_key => $agt_label ) : ?>
                                        <option value="<?php echo esc_attr( $agt_key ); ?>"><?php echo esc_html( $agt_label ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-field">
                                <label for="contact-mensagem">Mensagem <span class="req" aria-hidden="true">*</span></label>
                                <textarea id="contact-mensagem" name="mensagem" rows="5" minlength="10" maxlength="5000" required></textarea>
                            </div>

                            <div class="form-consent">
                                <input type="checkbox" id="contact-consent" name="consentimento" value="1" required>
                                <label for="contact-consent">Concordo com o uso dos meus dados exclusivamente para retorno deste contato, conforme a LGPD (Lei nº 13.709/2018).</label>
                            </div>

                            <button type="submit" class="btn btn-forest-primary btn-submit-contact" id="btn-submit-contact">
                                <?php agrotracer_the_icon( 'send', 18 ); ?><span>Enviar Mensagem</span>
                            </button>
                            <p class="form-footnote">As mensagens são encaminhadas para <?php echo esc_html( AGROTRACER_CONTACT_EMAIL ); ?>.</p>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>


<!-- Modal: Gestão de Fazendas e Lotes -->
<div class="agrotracer-modal" id="modal-gestao" role="dialog" aria-modal="true" aria-labelledby="modal-gestao-title" aria-hidden="true">
    <div class="modal-overlay" data-close="true"></div>
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 id="modal-gestao-title">Gestão de Fazendas e Lotes</h3>
            <button type="button" class="modal-close" data-close="true" aria-label="Fechar">&times;</button>
        </div>
        <div class="modal-body">
            <ul class="modal-points">
                <li><strong>Fazendas e talhões:</strong> estrutura hierárquica para organizar as áreas produtivas.</li>
                <li><strong>Vínculo temporal de animais (<code>lote_animais</code>):</strong> cada animal é associado ao lote com data de entrada e saída, preservando o histórico.</li>
                <li><strong>Linha do tempo de movimentações:</strong> registro cronológico auditável de entradas, saídas e transferências.</li>
            </ul>
        </div>
        <div class="modal-footer">
            <a href="<?php echo esc_url( $agt_app_url ); ?>" class="btn btn-forest-primary">Acessar Plataforma</a>
        </div>
    </div>
</div>

<!-- Modal: Manejo Nutricional -->
<div class="agrotracer-modal" id="modal-manejo" role="dialog" aria-modal="true" aria-labelledby="modal-manejo-title" aria-hidden="true">
    <div class="modal-overlay" data-close="true"></div>
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 id="modal-manejo-title">Manejo Nutricional Sem Sobreposição</h3>
            <button type="button" class="modal-close" data-close="true" aria-label="Fechar">&times;</button>
        </div>
        <div class="modal-body">
            <ul class="modal-points">
                <li><strong>Dietas e períodos produtivos:</strong> cada manejo registra dieta, data inicial e data final (dias inclusivos).</li>
                <li><strong>Validação de integridade temporal:</strong> períodos sobrepostos para o mesmo lote são rejeitados, evitando dupla contagem de emissões.</li>
                <li><strong>Base do cálculo de carbono:</strong> os períodos validados alimentam diretamente o Motor de Estimativa.</li>
            </ul>
        </div>
        <div class="modal-footer">
            <a href="#pegada-de-carbono" class="btn btn-forest-primary" data-close="true">Ver Cálculo de Carbono</a>
        </div>
    </div>
</div>

<?php
get_footer();
