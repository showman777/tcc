<?php require_once 'config.php';

$menu_id = $_GET['id'] ?? 0;

// Busca o cardápio
$stmt = $pdo->prepare("SELECT * FROM menus WHERE id = ?");
$stmt->execute([$menu_id]);
$menu = $stmt->fetch();

if (!$menu) {
    die("Cardápio não encontrado.");
}

$layout = $menu['layout'] ?? 1;

// Busca APENAS produtos ATIVOS
$stmt = $pdo->prepare("SELECT * FROM products WHERE menu_id = ? AND active = 1 ORDER BY category, name");
$stmt->execute([$menu_id]);
$products = $stmt->fetchAll();

$grouped = [];
foreach ($products as $p) {
    $cat = $p['category'] ?: 'Geral';
    $grouped[$cat][] = $p;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($menu['name']) ?> - Cardápio Digital</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #c0392b;
            --primary-light: #d4a373;
            --bg-light: #fdf8f5;
            --text-dark: #3e2723;
            --text-medium: #5d4037;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5ebe0;
            padding: 20px;
        }

        .menu-view {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
        }

        .language-switch {
            text-align: right;
            margin-bottom: 30px;
        }

        .language-switch button {
            background: #f0e6dc;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
            margin-left: 10px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .language-switch button.active {
            background: var(--primary);
            color: white;
        }

        .company-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .company-logo img {
            max-height: 120px;
            object-fit: contain;
            border-radius: 20px;
            padding: 8px;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        h1 {
            text-align: center;
            font-size: 3rem;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .menu-subtitle {
            text-align: center;
            color: var(--text-medium);
            margin-bottom: 40px;
            font-size: 1.1rem;
        }

        /* ===== LAYOUT 1 - CLÁSSICO ===== */
        .layout-1 .category h2 {
            font-size: 2rem;
            margin: 40px 0 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--primary);
            color: var(--text-dark);
        }

        .layout-1 .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .layout-1 .product-card {
            background: #faf6f2;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            border: 1px solid #f0e6dc;
        }

        .layout-1 .product-img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            background: #e8d9cc;
            display: block;
        }
        
        .layout-1 .no-photo {
            width: 100%;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8d9cc;
            color: #c0392b;
            font-size: 0.9rem;
        }

        .layout-1 .product-info {
            padding: 20px;
        }

        .layout-1 .product-name {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .layout-1 .product-desc {
            color: #6b4f44;
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .layout-1 .product-price {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.3rem;
        }

        /* ===== LAYOUT 2 - MODERNO ===== */
        .layout-2 .category h2 {
            font-size: 2rem;
            margin: 40px 0 20px;
            padding-bottom: 8px;
            border-bottom: 2px dashed var(--primary-light);
            color: var(--text-dark);
            display: inline-block;
        }

        .layout-2 .product-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .layout-2 .product-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #f0e6dc;
        }

        .layout-2 .product-img {
            width: 90px;
            height: 90px;
            border-radius: 16px;
            object-fit: cover;
            background: #e8d9cc;
            flex-shrink: 0;
            display: block;
        }
        
        .layout-2 .no-photo {
            width: 90px;
            height: 90px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8d9cc;
            color: #c0392b;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .layout-2 .product-content {
            flex: 1;
        }

        .layout-2 .product-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 5px;
        }

        .layout-2 .product-name {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--text-dark);
        }

        .layout-2 .product-price {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.2rem;
        }

        .layout-2 .product-desc {
            color: #6b4f44;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* ===== LAYOUT 3 - COMPACTO ===== */
        .layout-3 .category h2 {
            font-size: 1.8rem;
            margin: 30px 0 15px;
            color: var(--text-dark);
            border-left: 5px solid var(--primary);
            padding-left: 20px;
        }

        .layout-3 .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .layout-3 .product-table th {
            text-align: left;
            padding: 12px 8px;
            border-bottom: 2px solid var(--primary);
            color: var(--text-dark);
            font-weight: 600;
        }

        .layout-3 .product-table td {
            padding: 12px 8px;
            border-bottom: 1px solid #f0e6dc;
        }

        .layout-3 .product-img {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            object-fit: cover;
            background: #e8d9cc;
            display: block;
        }
        
        .layout-3 .no-photo {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8d9cc;
            color: #c0392b;
            font-size: 0.7rem;
        }

        .layout-3 .product-name {
            font-weight: 600;
            color: var(--text-dark);
        }

        .layout-3 .product-desc {
            color: #6b4f44;
            font-size: 0.9rem;
            margin-top: 4px;
        }

        .layout-3 .product-price {
            font-weight: 700;
            color: var(--primary);
        }

        .empty-message {
            text-align: center;
            padding: 60px;
            color: #6b4f44;
        }

        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .menu-view {
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 20px !important;
                max-width: 100% !important;
            }
            .language-switch {
                display: none !important;
            }
        }

        @media (max-width: 600px) {
            .menu-view { padding: 20px; }
            h1 { font-size: 2.2rem; }
            .layout-2 .product-item { flex-direction: column; }
            .layout-2 .product-img { width: 100%; height: 180px; }
        }
    </style>
</head>
<body>
    <div class="menu-view layout-<?= $layout ?>">
        <div class="language-switch">
            <button id="lang-pt" class="active">PT</button>
            <button id="lang-en">EN</button>
        </div>

        <?php if ($menu['company_image']): ?>
            <div class="company-logo">
                <img src="<?= UPLOAD_DIR . htmlspecialchars($menu['company_image']) ?>" alt="Logo da empresa">
            </div>
        <?php endif; ?>

        <h1><?= htmlspecialchars($menu['name']) ?></h1>
        <p class="menu-subtitle">Escolha seus favoritos</p>

        <?php if (empty($products)): ?>
            <div class="empty-message">
                <i class="fas fa-utensils" style="font-size: 3rem; opacity: 0.5; margin-bottom: 20px;"></i>
                <p>Este cardápio ainda não possui itens.</p>
            </div>
        <?php else: ?>
            <?php foreach ($grouped as $category => $items): ?>
                <div class="category">
                    <h2><?= htmlspecialchars($category) ?></h2>

                    <?php if ($layout == 1): ?>
                        <div class="product-grid">
                            <?php foreach ($items as $item): ?>
                                <div class="product-card">
                                    <?php if (!empty($item['photo'])): ?>
                                        <?php 
                                        // Verifica se é URL externa ou arquivo local
                                        if (filter_var($item['photo'], FILTER_VALIDATE_URL)) {
                                            $photoSrc = $item['photo'];
                                        } else {
                                            $photoSrc = UPLOAD_DIR . $item['photo'];
                                        }
                                        ?>
                                        <img src="<?= htmlspecialchars($photoSrc) ?>" 
                                             alt="<?= htmlspecialchars($item['name']) ?>" 
                                             class="product-img"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="no-photo" style="display: none;">Sem foto</div>
                                    <?php else: ?>
                                        <div class="no-photo">Sem foto</div>
                                    <?php endif; ?>
                                    <div class="product-info">
                                        <div class="product-name"><?= htmlspecialchars($item['name']) ?></div>
                                        <?php if ($item['description']): ?>
                                            <div class="product-desc"><?= nl2br(htmlspecialchars($item['description'])) ?></div>
                                        <?php endif; ?>
                                        <div class="product-price">R$ <?= number_format($item['price'], 2, ',', '.') ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ($layout == 2): ?>
                        <div class="product-list">
                            <?php foreach ($items as $item): ?>
                                <div class="product-item">
                                    <?php if (!empty($item['photo'])): ?>
                                        <?php 
                                        if (filter_var($item['photo'], FILTER_VALIDATE_URL)) {
                                            $photoSrc = $item['photo'];
                                        } else {
                                            $photoSrc = UPLOAD_DIR . $item['photo'];
                                        }
                                        ?>
                                        <img src="<?= htmlspecialchars($photoSrc) ?>" 
                                             alt="<?= htmlspecialchars($item['name']) ?>" 
                                             class="product-img"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="no-photo" style="display: none;">Sem foto</div>
                                    <?php else: ?>
                                        <div class="no-photo">Sem foto</div>
                                    <?php endif; ?>
                                    <div class="product-content">
                                        <div class="product-header">
                                            <span class="product-name"><?= htmlspecialchars($item['name']) ?></span>
                                            <span class="product-price">R$ <?= number_format($item['price'], 2, ',', '.') ?></span>
                                        </div>
                                        <?php if ($item['description']): ?>
                                            <div class="product-desc"><?= nl2br(htmlspecialchars($item['description'])) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php else: ?>
                        <table class="product-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Item</th>
                                    <th>Preço</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($item['photo'])): ?>
                                                <?php 
                                                if (filter_var($item['photo'], FILTER_VALIDATE_URL)) {
                                                    $photoSrc = $item['photo'];
                                                } else {
                                                    $photoSrc = UPLOAD_DIR . $item['photo'];
                                                }
                                                ?>
                                                <img src="<?= htmlspecialchars($photoSrc) ?>" 
                                                     alt="<?= htmlspecialchars($item['name']) ?>" 
                                                     class="product-img"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div class="no-photo" style="display: none;">—</div>
                                            <?php else: ?>
                                                <div class="no-photo">—</div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="product-name"><?= htmlspecialchars($item['name']) ?></div>
                                            <?php if ($item['description']): ?>
                                                <div class="product-desc"><?= htmlspecialchars($item['description']) ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="product-price">R$ <?= number_format($item['price'], 2, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script>
        let currentLang = 'pt';
        document.getElementById('lang-pt').addEventListener('click', () => setLang('pt'));
        document.getElementById('lang-en').addEventListener('click', () => setLang('en'));
        
        function setLang(lang) {
            currentLang = lang;
            document.querySelectorAll('.language-switch button').forEach(btn => btn.classList.remove('active'));
            document.getElementById(`lang-${lang}`).classList.add('active');
        }
    </script>
</body>
</html>