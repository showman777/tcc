<?php require_once 'config.php';
requireLogin();


$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
$totalUsers = $stmt->fetch()['total_users'];

$stmt = $pdo->query("SELECT COUNT(*) as total_menus FROM menus");
$totalMenus = $stmt->fetch()['total_menus'];

$stmt = $pdo->query("SELECT COUNT(*) as total_products FROM products");
$totalProducts = $stmt->fetch()['total_products'];


$stmt = $pdo->query("SELECT plan, COUNT(*) as count FROM users GROUP BY plan");
$planStats = $stmt->fetchAll();

$avgMenus = $totalUsers > 0 ? round($totalMenus / $totalUsers, 1) : 0;

$avgProducts = $totalMenus > 0 ? round($totalProducts / $totalMenus, 1) : 0;


$stmt = $pdo->query("SELECT company_name, email, plan, start_date FROM users ORDER BY start_date DESC LIMIT 10");
$lastUsers = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT u.company_name, u.email, u.plan, COUNT(m.id) as menu_count, 
           (SELECT COUNT(*) FROM products WHERE menu_id IN (SELECT id FROM menus WHERE user_id = u.id)) as product_count
    FROM users u 
    LEFT JOIN menus m ON u.id = m.user_id 
    GROUP BY u.id 
    ORDER BY menu_count DESC 
    LIMIT 10
");
$topUsers = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT m.name, m.created_at, u.company_name 
    FROM menus m 
    JOIN users u ON m.user_id = u.id 
    ORDER BY m.created_at DESC 
    LIMIT 10
");
$lastMenus = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estatísticas - Cardápio Ágil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .stats-container {
            padding: 20px 0;
        }
        
        .stats-header {
            margin-bottom: 40px;
        }
        
        .stats-header h2 {
            text-align: left;
            margin-bottom: 10px;
            font-size: 2.2rem;
            color: #3e2723;
        }
        
        .stats-header h2 i {
            color: #c0392b;
            margin-right: 10px;
        }
        
        .stats-subtitle {
            color: #5d4037;
            font-size: 1.1rem;
        }
        
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }
        
        .stat-card {
            background: white;
            padding: 30px 25px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(62, 39, 35, 0.08);
            border: 1px solid #f5ebe0;
            text-align: center;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(192, 57, 43, 0.12);
            border-color: #c0392b;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            color: white;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .stat-icon.blue {
            background: linear-gradient(135deg, #2980b9, #3498db);
        }
        
        .stat-icon.green {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
        }
        
        .stat-icon.orange {
            background: linear-gradient(135deg, #e67e22, #f39c12);
        }
        
        .stat-icon.purple {
            background: linear-gradient(135deg, #8e44ad, #9b59b6);
        }
        
        .stat-card .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: #3e2723;
            line-height: 1;
            margin-bottom: 8px;
        }
        
        .stat-card .stat-label {
            color: #5d4037;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .stat-card .stat-sub {
            color: #8d6e63;
            font-size: 0.85rem;
            margin-top: 5px;
        }
        
   
        .stats-section {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(62, 39, 35, 0.08);
            border: 1px solid #f5ebe0;
            margin-bottom: 30px;
        }
        
        .stats-section h3 {
            color: #3e2723;
            font-size: 1.3rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .stats-section h3 i {
            color: #c0392b;
        }
        
        .stats-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }
        
        .stats-table th {
            background: #f5ebe0;
            padding: 12px 18px;
            text-align: left;
            color: #3e2723;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .stats-table th:first-child {
            border-radius: 12px 0 0 12px;
        }
        
        .stats-table th:last-child {
            border-radius: 0 12px 12px 0;
        }
        
        .stats-table td {
            padding: 14px 18px;
            background: #fdf8f5;
            color: #5d4037;
            font-size: 0.95rem;
        }
        
        .stats-table td:first-child {
            border-radius: 12px 0 0 12px;
        }
        
        .stats-table td:last-child {
            border-radius: 0 12px 12px 0;
        }
        
        .stats-table tr:hover td {
            background: #f5ebe0;
        }
        
        .plan-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .plan-badge.gratis {
            background: #f5ebe0;
            color: #5d4037;
        }
        
        .plan-badge.vitalicio {
            background: #c0392b;
            color: white;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .plan-cards-mini {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .plan-mini-card {
            flex: 1;
            min-width: 150px;
            background: #fdf8f5;
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid #f5ebe0;
        }
        
        .plan-mini-card .count {
            font-size: 2rem;
            font-weight: 700;
            color: #c0392b;
        }
        
        .plan-mini-card .plan-name {
            color: #5d4037;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .stats-summary {
                grid-template-columns: 1fr 1fr;
            }
            
            .stats-section {
                padding: 20px 15px;
            }
            
            .stat-card .stat-number {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .stats-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                    <li><a href="dashboard.php">Dashboard</a></li>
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

    <main class="container stats-container">
        <div class="stats-header">
            <h2><i class="fas fa-chart-bar"></i> Estatísticas do Sistema</h2>
            <p class="stats-subtitle">Visão geral de usuários, cardápios e produtos</p>
        </div>

        <!-- Cards de resumo -->
        <div class="stats-summary">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?= $totalUsers ?></div>
                <div class="stat-label">Total de Usuários</div>
                <div class="stat-sub">Cadastrados no sistema</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="stat-number"><?= $totalMenus ?></div>
                <div class="stat-label">Total de Cardápios</div>
                <div class="stat-sub">Média: <?= $avgMenus ?> por usuário</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="stat-number"><?= $totalProducts ?></div>
                <div class="stat-label">Total de Produtos</div>
                <div class="stat-sub">Média: <?= $avgProducts ?> por cardápio</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="stat-number"><?= $totalUsers > 0 ? round(($totalMenus / ($totalUsers * 3)) * 100) : 0 ?>%</div>
                <div class="stat-label">Taxa de Uso</div>
                <div class="stat-sub">Cardápios / Limite máximo</div>
            </div>
        </div>

        <!-- Distribuição por plano -->
        <div class="stats-section">
            <h3><i class="fas fa-layer-group"></i> Distribuição por Plano</h3>
            <div class="plan-cards-mini">
                <?php foreach ($planStats as $plan): ?>
                <div class="plan-mini-card">
                    <div class="count"><?= $plan['count'] ?></div>
                    <div class="plan-name">
                        <?= $plan['plan'] == 'gratis' ? 'Grátis' : 'Vitalício' ?>
                    </div>
                    <div style="font-size: 0.8rem; color: #8d6e63; margin-top: 5px;">
                        <?= $totalUsers > 0 ? round(($plan['count'] / $totalUsers) * 100) : 0 ?>% do total
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Usuários com mais cardápios -->
        <div class="stats-section">
            <h3><i class="fas fa-trophy"></i> Top Usuários (Mais Cardápios)</h3>
            <div class="table-responsive">
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Empresa</th>
                            <th>Email</th>
                            <th>Plano</th>
                            <th>Cardápios</th>
                            <th>Produtos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topUsers)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #8d6e63;">Nenhum dado disponível</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($topUsers as $user): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($user['company_name']) ?></strong></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="plan-badge <?= $user['plan'] ?>">
                                    <?= $user['plan'] == 'gratis' ? 'Grátis' : 'Vitalício' ?>
                                </span>
                            </td>
                            <td><strong><?= $user['menu_count'] ?></strong></td>
                            <td><?= $user['product_count'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Últimos usuários cadastrados -->
        <div class="stats-section">
            <h3><i class="fas fa-user-plus"></i> Últimos Usuários Cadastrados</h3>
            <div class="table-responsive">
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Empresa</th>
                            <th>Email</th>
                            <th>Plano</th>
                            <th>Data Cadastro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($lastUsers)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #8d6e63;">Nenhum usuário cadastrado</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($lastUsers as $user): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($user['company_name']) ?></strong></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="plan-badge <?= $user['plan'] ?>">
                                    <?= $user['plan'] == 'gratis' ? 'Grátis' : 'Vitalício' ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($user['start_date'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Últimos cardápios criados -->
        <div class="stats-section">
            <h3><i class="fas fa-clock"></i> Últimos Cardápios Criados</h3>
            <div class="table-responsive">
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Cardápio</th>
                            <th>Empresa</th>
                            <th>Data Criação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($lastMenus)): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: #8d6e63;">Nenhum cardápio criado</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($lastMenus as $menu): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($menu['name']) ?></strong></td>
                            <td><?= htmlspecialchars($menu['company_name']) ?></td>
                            <td><?= date('d/m/Y', strtotime($menu['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Cardápio Ágil. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>