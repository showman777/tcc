<?php require_once 'config.php';
requireLogin();
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Define limites baseados no plano
if ($user['plan'] == 'gratis') {
    $maxMenus = 1;
    $maxProducts = 15;
    $plano_nome = 'Grátis';
} else {
    $maxMenus = 3;
    $maxProducts = PHP_INT_MAX;
    $plano_nome = 'Vitalício';
}

// Contagens
$stmt = $pdo->prepare("SELECT COUNT(*) FROM menus WHERE user_id = ?");
$stmt->execute([$user_id]);
$menuCount = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE menu_id IN (SELECT id FROM menus WHERE user_id = ?)");
$stmt->execute([$user_id]);
$totalProducts = $stmt->fetchColumn();

$user_id = $_SESSION['user_id'];

// Excluir cardápio
if (isset($_GET['delete_menu'])) {
    $delete_id = (int)$_GET['delete_menu'];
    $stmt = $pdo->prepare("SELECT id FROM menus WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    if ($stmt->fetch()) {
        // ON DELETE CASCADE já remove produtos, mas é seguro forçar
        $stmt = $pdo->prepare("DELETE FROM products WHERE menu_id = ?");
        $stmt->execute([$delete_id]);
        $stmt = $pdo->prepare("DELETE FROM menus WHERE id = ?");
        $stmt->execute([$delete_id]);
    }
    header('Location: dashboard.php?msg=deleted');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM menus WHERE user_id = ?");
$stmt->execute([$user_id]);
$menuCount = $stmt->fetchColumn();

$maxMenus = 3;

$stmt = $pdo->prepare("SELECT * FROM menus WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$menus = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Cardápio Ágil</title>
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
    <li><a href="planos.php">Planos</a></li>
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
<br>
<br>
<br>

    <main class="container dashboard">
        <h2>Bem-vindo, <?= htmlspecialchars($user['company_name']) ?></h2>
        <p class="dashboard-info">Plano: <?= $plano_nome ?> | Início: <?= date('d/m/Y', strtotime($user['start_date'])) ?></p>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> Cardápio excluído com sucesso!
            </div>
        <?php endif; ?>
<br>
        <?php if ($menuCount < $maxMenus): ?>
            <a href="criar.php" class="btn"><i class="fas fa-plus"></i> Criar novo cardápio</a>
        <?php else: ?>
            <p class="info">Você já atingiu o limite de <?= $maxMenus ?> cardápios do seu plano.</p>
        <?php endif; ?>
<br><br><br><br>
        <h3>Seus Cardápios</h3>
        <?php if (empty($menus)): ?>
            <p class="empty-message">Você ainda não criou nenhum cardápio.</p>
        <?php else: ?>
            <div class="menu-grid">
                <?php foreach ($menus as $menu): ?>
                    <div class="menu-card">
                      <?php if ($menu['company_image']): ?>
    <img src="<?= UPLOAD_DIR . htmlspecialchars($menu['company_image']) ?>" alt="Logo" style="width: 80px; height: 80px; object-fit: contain; border-radius: 12px; margin-bottom: 10px;">
<?php else: ?>
    <div class="menu-logo-placeholder"><i class="fas fa-store"></i> Sem logo</div>
<?php endif; ?>
                        <h4><?= htmlspecialchars($menu['name']) ?></h4>
                        <p>Criado em: <?= date('d/m/Y', strtotime($menu['created_at'])) ?></p>
                        <div class="menu-actions">
                            <a href="gerenciar.php?id=<?= $menu['id'] ?>" class="btn btn-small"><i class="fas fa-edit"></i> Gerenciar</a>
                            <a href="clientevisu.php?id=<?= $menu['id'] ?>" target="_blank" class="btn btn-outline btn-small"><i class="fas fa-eye"></i> Visualizar</a>
                            <a href="qr.php?id=<?= $menu['id'] ?>" target="_blank" class="btn btn-outline btn-small"><i class="fas fa-qrcode"></i> QR Code</a>
                            <a href="?delete_menu=<?= $menu['id'] ?>" class="btn-delete-menu" onclick="return confirm('Tem certeza que deseja excluir este cardápio? Todos os produtos serão removidos.');">
                                <i class="fas fa-trash-alt"></i> Excluir
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <!-- rodapé limpo -->
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>