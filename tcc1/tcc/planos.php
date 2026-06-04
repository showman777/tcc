<?php require_once 'config.php';
requireLogin(); 

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan'])) {
    $novo_plano = $_POST['plan'];
    if (in_array($novo_plano, ['gratis', 'vitalicio'])) {
        $stmt = $pdo->prepare("UPDATE users SET plan = ? WHERE id = ?");
        $stmt->execute([$novo_plano, $user_id]);
        header('Location: dashboard.php?plano_atualizado=1');
        exit;
    }
}

$stmt = $pdo->prepare("SELECT plan FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$plano_atual = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha seu Plano - Cardápio Ágil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="logo">
                    <img src="logo2.png" alt="Cardápio Ágil" class="logo-img">
                    <span class="logo-text">Cardápio Ágil</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="dashboard.php">Início</a></li>
                    <li><a href="logout.php" class="btn-register">Sair</a></li>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <h2>Escolha seu Plano</h2>
        <p class="section-description">Seu plano atual: <strong><?= $plano_atual == 'gratis' ? 'Grátis' : 'Vitalício' ?></strong></p>

        <div class="plan-cards">
            <div class="plan-card <?= $plano_atual == 'gratis' ? 'plan-ativo' : '' ?>">
                <h3>Grátis</h3>
                <p class="price">R$ 0 <span>para sempre</span></p>
                <ul>
                    <li><i class="fas fa-check"></i> Até 15 produtos</li>
                    <li><i class="fas fa-check"></i> 1 cardápio</li>
                    <li><i class="fas fa-check"></i> QR Code personalizado</li>
                    <li><i class="fas fa-check"></i> Atualizações ilimitadas</li>
                    <li><i class="fas fa-check"></i> Suporte por email</li>
                    <li><i class="fas fa-check"></i> Cardápio responsivo</li>
                </ul>
                <?php if ($plano_atual == 'gratis'): ?>
                    <button class="btn btn-outline" disabled>Plano atual</button>
                <?php else: ?>
                    <form method="post">
                        <input type="hidden" name="plan" value="gratis">
                        <button type="submit" class="btn btn-outline">Mudar para Grátis</button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="plan-card plan-destaque <?= $plano_atual == 'vitalicio' ? 'plan-ativo' : '' ?>">
                <h3>Vitalício</h3>
                <p class="price">R$ 39,90 <span>pagamento único</span></p>
                <ul>
                    <li><i class="fas fa-check"></i> Produtos ilimitados</li>
                    <li><i class="fas fa-check"></i> Até 3 cardápios</li>
                    <li><i class="fas fa-check"></i> Fotos de alta qualidade</li>
                    <li><i class="fas fa-check"></i> Personalização completa</li>
                    <li><i class="fas fa-check"></i> Categorias personalizadas</li>
                    <li><i class="fas fa-check"></i> Relatórios detalhados</li>
                    <li><i class="fas fa-check"></i> Suporte prioritário 24/7</li>
                    <li><i class="fas fa-check"></i> Sem marca d'água</li>
                    <li><i class="fas fa-check"></i> Acesso vitalício</li>
                    <li><i class="fas fa-check"></i> Todas as atualizações futuras</li>
                </ul>
                <?php if ($plano_atual == 'vitalicio'): ?>
                    <button class="btn" disabled>Plano atual</button>
                <?php else: ?>
                    <form method="post">
                        <input type="hidden" name="plan" value="vitalicio">
                        <button type="submit" class="btn">Escolher Vitalício</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>