<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio Ágil - Início</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="logo">
                    <img src="logo4.png" alt="Cardápio Ágil" class="logo-img">
                    <span class="logo-text">Cardápio Ágil</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="#inicio">Início</a></li>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="#planos">Planos</a></li>
                    <li><a href="#contato">Contato</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="logout.php">Sair</a></li>
                    <?php else: ?>
                      <li><a href="login.php" class="btn-login">Login</a></li>
                        <li><a href="registro.php" class="btn-register">Cadastrar</a></li>
                    <?php endif; ?>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section id="inicio" class="hero">
            <div class="container hero-content">
                <div class="hero-logo">
                    <img src="logo4.png" alt="Cardápio Ágil" class="hero-logo-img">
                </div>
                <h2>Digitalize seu cardápio com agilidade</h2>
                <p>Nascido da experiência real de um empreendedor que cansou de imprimir cardápios toda semana. Crie, atualize e compartilhe seu menu em segundos.</p>
              <a href="registro.php" class="btn">Comece agora</a>
            </div>
        </section>

        <section id="sobre" class="about">
            <div class="container">
                <h2>Sobre o Cardápio Ágil</h2>
                <div class="about-content">
                    <p>O Cardápio Fácil nasceu de um problema real enfrentado por pequenos comerciantes do setor alimentício.

Manter cardápios impressos atualizados é caro, trabalhoso e gera desperdício. A cada mudança de preço ou produto, é preciso reimprimir tudo. Além disso, cardápios físicos se desgastam rapidamente e podem transmitir uma imagem ultrapassada do negócio.

Com o Cardápio Fácil, você atualiza preços e produtos em segundos, seus clientes acessam via QR Code, e você economiza com impressões. Simples, prático e profissional.
</p>
                </div>
            </div>
        </section>

        <section id="planos" class="plans">
            <div class="container">
                <h2>Nossos Planos</h2>
                <div class="plan-cards">
                    <div class="plan-card">
                        <h3>Grátis</h3>
                        <p class="price">R$ 0 <span>para sempre</span></p>
                        <ul>
                            <li>Até 15 produtos</li>
                            <li>QR Code personalizado</li>
                            <li>Atualizações ilimitadas</li>
                            <li>Suporte por email</li>
                            <li>Cardápio responsivo</li>
                        </ul>
                       <a href="registro.php" class="btn btn-outline">Começar grátis</a>
                    </div>
                    <div class="plan-card plan-destaque">
                        <h3>Vitalício</h3>
                        <p class="price">R$ 39,90 <span>pagamento único</span></p>
                        <ul>
                            <li>Produtos ilimitados</li>
                            <li>Fotos de alta qualidade</li>
                            <li>Personalização completa</li>
                            <li>Categorias personalizadas</li>
                            <li>Relatórios detalhados</li>
                            <li>Suporte prioritário 24/7</li>
                            <li>Sem marca d'água</li>
                            <li>Múltiplos cardápios</li>
                            <li>Acesso vitalício</li>
                            <li>Todas as atualizações futuras</li>
                        </ul>
                        <a href="registro.php" class="btn">Assinar Vitalício</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="contato" class="contact">
            <div class="container">
                <h2>Contato</h2>
                <p>Dúvidas? Fale conosco pelo email <a href="mailto:contato@cardapioagil.com">contato@cardapioagil.com</a></p>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Cardápio Ágil. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>