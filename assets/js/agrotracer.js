/**
 * AgroTracer Interactive Script
 * Version: 3.3.0
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // -------------------------------------------------------------------------
    // 1. Header scroll effect & Mobile Menu Toggle
    // -------------------------------------------------------------------------
    const siteHeader = document.getElementById('site-header');
    const mobileToggle = document.getElementById('mobile-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');

    window.addEventListener('scroll', function() {
        if (!siteHeader) return;
        if (window.scrollY > 30) {
            siteHeader.classList.add('scrolled');
        } else {
            siteHeader.classList.remove('scrolled');
        }
    }, { passive: true });

    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', function() {
            const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
            mobileToggle.setAttribute('aria-expanded', !isExpanded);
            mobileDrawer.classList.toggle('active');
        });

        // Close drawer when clicking a mobile nav link
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileDrawer.classList.remove('active');
            });
        });
    }

    // -------------------------------------------------------------------------
    // 2. Active Anchor Link Spy on Scroll
    // -------------------------------------------------------------------------
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    function updateActiveNav() {
        const scrollPosition = window.scrollY + 120;

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + sectionId) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    window.addEventListener('scroll', updateActiveNav, { passive: true });

    // -------------------------------------------------------------------------
    // 3. Copy SHA-256 Hash to Clipboard with Toast Feedback
    // -------------------------------------------------------------------------
    const btnCopyHash = document.getElementById('btn-copy-hash');
    const sampleHashEl = document.getElementById('sample-sha-hash');
    const toast = document.getElementById('agrotracer-toast');
    const toastMessage = document.getElementById('toast-message');
    const defaultShaHash = '8f4e2c9a1b73fe89d0124567acbdff013489eeba56789012345678abcdef9a1b';

    function showToast(message) {
        if (!toast || !toastMessage) return;
        toastMessage.textContent = message;
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3200);
    }

    function fallbackCopy(text) {
        const tempInput = document.createElement('textarea');
        tempInput.value = text;
        tempInput.setAttribute('readonly', '');
        tempInput.style.position = 'absolute';
        tempInput.style.left = '-9999px';
        document.body.appendChild(tempInput);
        tempInput.select();
        try {
            document.execCommand('copy');
        } catch (err) {
            console.warn('Fallback copy error:', err);
        }
        document.body.removeChild(tempInput);
    }

    if (btnCopyHash) {
        btnCopyHash.addEventListener('click', function(e) {
            e.preventDefault();
            const fullHash = (sampleHashEl && sampleHashEl.getAttribute('data-full-hash')) || defaultShaHash;
            const copyBtnText = btnCopyHash.querySelector('.copy-text');
            
            function onCopySuccess() {
                if (copyBtnText) copyBtnText.textContent = 'Copiado!';
                showToast('Hash SHA-256 copiado para a área de transferência!');
                setTimeout(() => {
                    if (copyBtnText) copyBtnText.textContent = 'Copiar';
                }, 2500);
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(fullHash).then(onCopySuccess).catch(() => {
                    fallbackCopy(fullHash);
                    onCopySuccess();
                });
            } else {
                fallbackCopy(fullHash);
                onCopySuccess();
            }
        });
    }

    if (sampleHashEl) {
        sampleHashEl.addEventListener('click', function() {
            if (btnCopyHash) btnCopyHash.click();
        });
    }

    // -------------------------------------------------------------------------
    // 4. Modals Controller
    // -------------------------------------------------------------------------
    const modalTriggers = document.querySelectorAll('[data-modal]');
    const modals = document.querySelectorAll('.agrotracer-modal');

    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalId = this.getAttribute('data-modal');
            const targetModal = document.getElementById(modalId);
            if (targetModal) {
                targetModal.classList.add('active');
                targetModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    modals.forEach(modal => {
        modal.querySelectorAll('[data-close="true"]').forEach(closeBtn => {
            closeBtn.addEventListener('click', function() {
                modal.classList.remove('active');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            });
        });
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            modals.forEach(modal => {
                if (modal.classList.contains('active')) {
                    modal.classList.remove('active');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }
            });
        }
    });

    // -------------------------------------------------------------------------
    // 5. Interactive Lot Lookup (Consulta Pública LGPD Safe)
    // -------------------------------------------------------------------------
    const lookupForm = document.getElementById('public-lookup-form');
    const lotInput = document.getElementById('lot-query-input');
    const resultCard = document.getElementById('lookup-result-display');

    const mockDatabase = {
        'LT-2026-001': {
            id: 'LT-2026-001',
            status: 'VÁLIDO',
            origem: 'Fazenda Modelo • Campo Grande/MS',
            dataAbate: '20/08/2026',
            emissaoTotal: '13.650,000 kg CO2e',
            intensidade: '0,954 kg CO2e / kg carcaça',
            metodo: 'CARBONENGINE-MVP-1.0 (Parâmetros Versionados)',
            sha: '8f4e2c9a1b73fe89d0124567acbdff013489eeba56789012345678abcdef9a1b'
        },
        'LT-2026-002': {
            id: 'LT-2026-002',
            status: 'VÁLIDO',
            origem: 'Estância Pantaneira • Corumbá/MS',
            dataAbate: '12/09/2026',
            emissaoTotal: '11.820,500 kg CO2e',
            intensidade: '0,912 kg CO2e / kg carcaça',
            metodo: 'CARBONENGINE-MVP-1.0 (Parâmetros Versionados)',
            sha: '3c8e41bf902d1847aef419cb7d6e5a0123489bca12345678abcdef8f4e2c9a'
        }
    };

    if (lookupForm && lotInput && resultCard) {
        lookupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = (lotInput.value || '').trim().toUpperCase();
            
            const btnSubmit = document.getElementById('btn-submit-lookup');
            const originalBtnHtml = btnSubmit ? btnSubmit.innerHTML : '';
            if (btnSubmit) {
                btnSubmit.innerHTML = '<span>Verificando...</span>';
                btnSubmit.disabled = true;
            }

            setTimeout(() => {
                if (btnSubmit) {
                    btnSubmit.innerHTML = originalBtnHtml;
                    btnSubmit.disabled = false;
                }

                const data = mockDatabase[query] || {
                    id: query || 'LT-2026-001',
                    status: 'VÁLIDO',
                    origem: 'Fazenda Certificada AgroTracer • Brasil',
                    dataAbate: 'Aguardando Abate / Em Manejo',
                    emissaoTotal: '12.400,000 kg CO2e (Projeção)',
                    intensidade: '0,935 kg CO2e / kg carcaça',
                    metodo: 'CARBONENGINE-MVP-1.0 (Demonstração)',
                    sha: 'a1b2c3d4e5f60718293a4b5c6d7e8f90123456789abcdef0123456789abcdef0'
                };

                resultCard.innerHTML = `
                    <div class="result-badge-bar">
                        <span class="badge-tag-verified">
                            <svg class="icon icon-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"/></svg>
                            REGISTRO ENCONTRADO &bull; STATUS: ${data.status}
                        </span>
                        <span class="badge-timestamp">Dados de demonstração (Didático/Sintético)</span>
                    </div>
                    <div class="result-grid">
                        <div class="result-item"><span class="r-label">Código do Lote</span><span class="r-val mono">${data.id}</span></div>
                        <div class="result-item"><span class="r-label">Origem Declarada</span><span class="r-val">${data.origem}</span></div>
                        <div class="result-item"><span class="r-label">Data de Abate / Fechamento</span><span class="r-val">${data.dataAbate}</span></div>
                        <div class="result-item"><span class="r-label">Emissão Total Estimada</span><span class="r-val">${data.emissaoTotal}</span></div>
                        <div class="result-item"><span class="r-label">Intensidade de Carbono</span><span class="r-val text-emerald">${data.intensidade}</span></div>
                        <div class="result-item"><span class="r-label">Método</span><span class="r-val">${data.metodo}</span></div>
                    </div>
                    <div class="result-hash-footer">
                        <div class="hash-meta-info">
                            <strong>Snapshot SHA-256</strong>
                            <code>${data.sha}</code>
                        </div>
                    </div>
                `;

                showToast(`Certificado do Lote ${data.id} consultado com sucesso!`);
            }, 350);
        });
    }

    // Scroll to contact feedback if present in URL
    const contactNotice = document.getElementById('contact-notice');
    if (contactNotice) {
        contactNotice.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
