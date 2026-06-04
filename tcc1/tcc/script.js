document.addEventListener('DOMContentLoaded', () => {
    // ===== MENU HAMBURGER =====
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }

    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
        });
    });

    // ===== SELEÇÃO DE LAYOUT NA PÁGINA CRIAR.PHP =====
    const layoutCards = document.querySelectorAll('.layout-card');
    
    if (layoutCards.length > 0) {
        layoutCards.forEach(card => {
            card.addEventListener('click', function() {
                // Remove classe 'selected' de todos os cards
                layoutCards.forEach(c => c.classList.remove('selected'));
                // Adiciona ao card clicado
                this.classList.add('selected');
                // Marca o radio button correspondente
                const radio = this.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            });
        });

        // Validação do formulário (garante que um layout foi selecionado)
        const createForm = document.getElementById('createForm');
        if (createForm) {
            createForm.addEventListener('submit', function(e) {
                const selected = document.querySelector('input[name="layout"]:checked');
                if (!selected) {
                    e.preventDefault();
                    alert('Por favor, selecione um layout antes de continuar.');
                }
            });
        }
    }
});
document.addEventListener('DOMContentLoaded', () => {
    // ===== MENU HAMBURGER =====
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }

    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
        });
    });

    // ===== SELEÇÃO DE LAYOUT NA PÁGINA CRIAR.PHP =====
    const layoutCards = document.querySelectorAll('.layout-card');
    
    if (layoutCards.length > 0) {
        layoutCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Não ativa se clicou no botão "Ver exemplo"
                if (e.target.classList.contains('btn-preview')) return;
                
                layoutCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                const radio = this.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            });
        });

        // Validação do formulário
        const createForm = document.getElementById('createForm');
        if (createForm) {
            createForm.addEventListener('submit', function(e) {
                const selected = document.querySelector('input[name="layout"]:checked');
                if (!selected) {
                    e.preventDefault();
                    alert('Por favor, selecione um layout antes de continuar.');
                }
            });
        }

        // ===== MODAL "VER EXEMPLO" =====
        const modal = document.getElementById('previewModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalContent = document.getElementById('modalPreviewContent');
        const closeBtn = document.querySelector('.close');

        const previewButtons = document.querySelectorAll('.btn-preview');
        previewButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const layout = this.getAttribute('data-layout');
                
                // Define título e conteúdo baseado no layout
                if (layout === '1') {
                    modalTitle.textContent = 'Layout Clássico - Exemplo';
                    modalContent.innerHTML = `
                        <div class="modal-example">
                            <div style="text-align:center; margin-bottom:20px;">
                                <div style="width:60px; height:60px; background:#e67e22; border-radius:50%; margin:0 auto;"></div>
                                <h4 style="margin-top:10px;">Cantina Italiana</h4>
                            </div>
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                <div style="background:#fdf8f5; border-radius:12px; padding:10px;">
                                    <div style="width:100%; height:80px; background:#d4a373; border-radius:8px; opacity:0.7;"></div>
                                    <div style="margin-top:8px; font-weight:bold;">Pizza Margherita</div>
                                    <div style="color:#c0392b;">R$ 45,90</div>
                                </div>
                                <div style="background:#fdf8f5; border-radius:12px; padding:10px;">
                                    <div style="width:100%; height:80px; background:#d4a373; border-radius:8px; opacity:0.7;"></div>
                                    <div style="margin-top:8px; font-weight:bold;">Hambúrguer</div>
                                    <div style="color:#c0392b;">R$ 32,50</div>
                                </div>
                            </div>
                            <p style="margin-top:15px; font-style:italic; color:#5d4037;">* As imagens são ilustrativas. Você poderá adicionar suas próprias fotos depois.</p>
                        </div>
                    `;
                } else if (layout === '2') {
                    modalTitle.textContent = 'Layout Moderno - Exemplo';
                    modalContent.innerHTML = `
                        <div class="modal-example">
                            <div style="display:flex; align-items:center; gap:10px; margin-bottom:20px;">
                                <div style="width:50px; height:50px; background:#6c5ce7; border-radius:12px;"></div>
                                <h4>Café Aconchego</h4>
                            </div>
                            <div>
                                <div style="display:flex; align-items:center; gap:10px; padding:10px 0; border-bottom:1px dashed #d4a373;">
                                    <div style="width:40px; height:40px; background:#a463f5; border-radius:8px;"></div>
                                    <div style="flex:1;"><strong>Café Expresso</strong><br><small>Café premium moído na hora</small></div>
                                    <div style="font-weight:bold; color:#c0392b;">R$ 6,00</div>
                                </div>
                                <div style="display:flex; align-items:center; gap:10px; padding:10px 0; border-bottom:1px dashed #d4a373;">
                                    <div style="width:40px; height:40px; background:#a463f5; border-radius:8px;"></div>
                                    <div style="flex:1;"><strong>Cappuccino</strong><br><small>Com leite vaporizado e canela</small></div>
                                    <div style="font-weight:bold; color:#c0392b;">R$ 9,50</div>
                                </div>
                            </div>
                            <p style="margin-top:15px; font-style:italic; color:#5d4037;">* Layout ideal para destacar descrições e criar uma experiência elegante.</p>
                        </div>
                    `;
                } else {
                    modalTitle.textContent = 'Layout Minimalista - Exemplo';
                    modalContent.innerHTML = `
                        <div class="modal-example">
                            <div style="display:flex; align-items:center; gap:8px; margin-bottom:20px;">
                                <div style="width:40px; height:40px; background:#c0392b; border-radius:6px;"></div>
                                <h4>Food Truck Express</h4>
                            </div>
                            <div>
                                <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f5ebe0;"><span>Pastel de Carne</span><span style="color:#c0392b;">R$ 8,00</span></div>
                                <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f5ebe0;"><span>Pastel de Queijo</span><span style="color:#c0392b;">R$ 7,00</span></div>
                                <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f5ebe0;"><span>Caldo de Cana</span><span style="color:#c0392b;">R$ 5,00</span></div>
                            </div>
                            <p style="margin-top:15px; font-style:italic; color:#5d4037;">* Design direto e funcional, perfeito para cardápios enxutos.</p>
                        </div>
                    `;
                }
                
                modal.style.display = 'block';
            });
        });

        // Fechar modal
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                modal.style.display = 'none';
            });
        }

        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    }
});  

document.addEventListener('DOMContentLoaded', () => {
    // ===== MENU HAMBURGER =====
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }

    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
        });
    });

    // ===== SELEÇÃO DE LAYOUT NA PÁGINA CRIAR.PHP =====
    const layoutCards = document.querySelectorAll('.layout-card');
    
    if (layoutCards.length > 0) {
        // Clique no card inteiro
        layoutCards.forEach(card => {
            card.addEventListener('click', function() {
                layoutCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                const radio = this.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            });
        });

        // Clique no botão "Selecionar"
        document.querySelectorAll('.btn-select-layout').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const card = this.closest('.layout-card');
                if (card) {
                    layoutCards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');
                    const radio = card.querySelector('input[type="radio"]');
                    if (radio) radio.checked = true;
                }
            });
        });

        // Validação do formulário
        const createForm = document.getElementById('createForm');
        if (createForm) {
            createForm.addEventListener('submit', function(e) {
                const selected = document.querySelector('input[name="layout"]:checked');
                if (!selected) {
                    e.preventDefault();
                    alert('Por favor, selecione um layout antes de continuar.');
                }
            });
        }
    }
});