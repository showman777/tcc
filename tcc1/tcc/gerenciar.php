<?php require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$menu_id = isset($_GET['id']) ? sanitizeInt($_GET['id']) : 0;

// Verifica se o menu pertence ao usuário
$stmt = $pdo->prepare("SELECT * FROM menus WHERE id = ? AND user_id = ?");
$stmt->execute([$menu_id, $user_id]);
$menu = $stmt->fetch();
if (!$menu) {
    die("Cardápio não encontrado ou acesso negado.");
}

// Adicionar produto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    // Sanitização dos dados
    $name = sanitizeString($_POST['name']);
    $description = sanitizeString($_POST['description']);
    $price = sanitizeFloat($_POST['price']);
    $category = sanitizeString($_POST['category']);
    $photo_url = sanitizeUrl($_POST['photo_url']);
    $photo = '';
    
    // Validações
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Nome do produto é obrigatório.";
    }
    
    if (strlen($name) > 100) {
        $errors[] = "Nome do produto muito longo (máximo 100 caracteres).";
    }
    
    if ($price === false || $price < 0) {
        $errors[] = "Preço inválido.";
    }
    
    if ($price > 99999.99) {
        $errors[] = "Preço muito alto.";
    }
    
    if (strlen($description) > 500) {
        $errors[] = "Descrição muito longa (máximo 500 caracteres).";
    }
    
    if (empty($errors)) {
        // Processa a foto (URL ou upload)
        if (!empty($photo_url)) {
            $photo = $photo_url;
        } elseif (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            // Validação do upload
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB
            
            $fileType = $_FILES['photo']['type'];
            $fileSize = $_FILES['photo']['size'];
            
            if (!in_array($fileType, $allowedTypes)) {
                $errors[] = "Tipo de arquivo não permitido. Use JPG, PNG, GIF ou WebP.";
            } elseif ($fileSize > $maxSize) {
                $errors[] = "Arquivo muito grande. Máximo 5MB.";
            } else {
                $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                // Garante extensão segura
                $ext = strtolower($ext);
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $ext = 'jpg';
                }
                
                $filename = uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $destination = UPLOAD_DIR . $filename;
                
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                    $photo = $filename;
                } else {
                    $errors[] = "Erro ao fazer upload da imagem.";
                }
            }
        }
        
        if (empty($errors)) {
            $stmt = $pdo->prepare("INSERT INTO products (menu_id, name, description, price, category, photo) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$menu_id, $name, $description, $price, $category, $photo]);
            header("Location: gerenciar.php?id=$menu_id&sucesso=1");
            exit;
        }
    }
    
    // Se houver erros, armazena na sessão para exibir
    if (!empty($errors)) {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'category' => $category,
            'photo_url' => $photo_url
        ];
        header("Location: gerenciar.php?id=$menu_id");
        exit;
    }
}

// Recupera dados do formulário e erros da sessão
$form_errors = $_SESSION['form_errors'] ?? [];
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_data']);

// Excluir produto
if (isset($_GET['delete'])) {
    $product_id = sanitizeInt($_GET['delete']);
    if ($product_id) {
        // Verifica se o produto pertence ao menu do usuário
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND menu_id = ?");
        $stmt->execute([$product_id, $menu_id]);
    }
    header("Location: gerenciar.php?id=$menu_id&msg=deletado");
    exit;
}

// Alternar status ativo/inativo
if (isset($_GET['toggle'])) {
    $product_id = sanitizeInt($_GET['toggle']);
    if ($product_id) {
        $stmt = $pdo->prepare("UPDATE products SET active = NOT active WHERE id = ? AND menu_id = ?");
        $stmt->execute([$product_id, $menu_id]);
    }
    header("Location: gerenciar.php?id=$menu_id&msg=status");
    exit;
}

// Buscar informações do usuário para verificar limites
$stmt = $pdo->prepare("SELECT plan FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_plan = $stmt->fetchColumn();
$maxProducts = ($user_plan == 'gratis') ? 15 : PHP_INT_MAX;

// Listar produtos
$stmt = $pdo->prepare("SELECT * FROM products WHERE menu_id = ? ORDER BY category, name");
$stmt->execute([$menu_id]);
$products = $stmt->fetchAll();

$activeCount = 0;
$inactiveCount = 0;
foreach ($products as $p) {
    if ($p['active']) $activeCount++;
    else $inactiveCount++;
}

$totalProducts = count($products);
$canAddMore = $totalProducts < $maxProducts;

// Mensagens de feedback
$successMessage = '';
$errorMessage = '';
$infoMessage = '';

if (isset($_GET['sucesso'])) {
    $successMessage = 'Produto adicionado com sucesso!';
}

if (isset($_GET['msg']) && $_GET['msg'] == 'deletado') {
    $successMessage = 'Produto excluído com sucesso!';
}

if (isset($_GET['msg']) && $_GET['msg'] == 'status') {
    $infoMessage = 'Status do produto alterado!';
}

if (isset($_GET['erro'])) {
    $errorMessage = safeOutput($_GET['erro']);
}

if (!$canAddMore && $user_plan == 'gratis') {
    $infoMessage = 'Você atingiu o limite de 15 produtos do plano Grátis. Faça upgrade para adicionar mais.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Cardápio - Cardápio Ágil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Estilos para mensagens de feedback */
        .feedback-message {
            padding: 15px 20px;
            border-radius: 16px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }
        
        .feedback-message.success {
            background: #2ecc71;
            color: white;
        }
        
        .feedback-message.error {
            background: #e74c3c;
            color: white;
        }
        
        .feedback-message.info {
            background: #f39c12;
            color: white;
        }
        
        .feedback-message i {
            font-size: 1.2rem;
        }
        
        /* Estilo para campos com erro */
        .input-error {
            border-color: #e74c3c !important;
            background: #fff5f5 !important;
        }
        
        .error-text {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 5px;
        }
        
        /* Contador de caracteres */
        .char-counter {
            font-size: 0.8rem;
            color: #8d6e63;
            text-align: right;
            margin-top: 5px;
        }
        
        /* Estilo do select */
        select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #f5ebe0;
            border-radius: 16px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            background: #fdf8f5;
            color: #3e2723;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%235d4037' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
            padding-right: 45px;
        }
        
        select:focus {
            border-color: #c0392b;
            outline: none;
            background: white;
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
                    <li><a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
                    <li><a href="estatisticas.php"><i class="fas fa-chart-bar"></i> Estatísticas</a></li>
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
        <div class="page-header">
            <div>
                <h2><i class="fas fa-edit" style="margin-right: 10px; color: #c0392b;"></i> <?= safeOutput($menu['name']) ?></h2>
                <p class="menu-stats">
                    <span class="stat-badge"><i class="fas fa-box"></i> <?= $totalProducts ?> produtos</span>
                    <span class="stat-badge active"><i class="fas fa-eye"></i> <?= $activeCount ?> ativos</span>
                    <span class="stat-badge inactive"><i class="fas fa-eye-slash"></i> <?= $inactiveCount ?> inativos</span>
                    <?php if ($user_plan == 'gratis'): ?>
                        <span class="stat-badge"><i class="fas fa-info-circle"></i> Limite: <?= $totalProducts ?>/15</span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Voltar</a>
                <a href="qr.php?id=<?= $menu_id ?>" target="_blank" class="btn btn-outline"><i class="fas fa-qrcode"></i> QR Code</a>
                <a href="clientevisu.php?id=<?= $menu_id ?>" target="_blank" class="btn btn-outline"><i class="fas fa-eye"></i> Visualizar</a>
            </div>
        </div>

        <?php if ($successMessage): ?>
            <div class="feedback-message success">
                <i class="fas fa-check-circle"></i>
                <?= safeOutput($successMessage) ?>
            </div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <div class="feedback-message error">
                <i class="fas fa-exclamation-circle"></i>
                <?= $errorMessage ?>
            </div>
        <?php endif; ?>

        <?php if ($infoMessage): ?>
            <div class="feedback-message info">
                <i class="fas fa-info-circle"></i>
                <?= safeOutput($infoMessage) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($form_errors)): ?>
            <div class="feedback-message error">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Corrija os seguintes erros:</strong>
                    <ul style="margin: 5px 0 0 20px; padding: 0;">
                        <?php foreach ($form_errors as $err): ?>
                            <li><?= safeOutput($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($canAddMore): ?>
        <div class="add-product-card">
            <div class="card-header">
                <h3><i class="fas fa-plus-circle"></i> Adicionar novo produto</h3>
                <p>Preencha os dados. Você pode enviar uma imagem ou colar um link (URL).</p>
            </div>
            <form method="post" enctype="multipart/form-data" class="add-product-form" id="productForm" novalidate>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Nome do produto <span class="required">*</span></label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               placeholder="Ex: Pizza Margherita" 
                               maxlength="100"
                               value="<?= safeOutput($form_data['name'] ?? '') ?>"
                               class="<?= isset($form_errors[0]) && strpos($form_errors[0], 'Nome') !== false ? 'input-error' : '' ?>"
                               required>
                        <div class="char-counter" id="nameCounter">0/100</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Categoria</label>
                        <select name="category" id="category">
                            <option value="">Selecione uma categoria</option>
                            <option value="Salgado" <?= (isset($form_data['category']) && $form_data['category'] == 'Salgado') ? 'selected' : '' ?>>Salgado</option>
                            <option value="Doce" <?= (isset($form_data['category']) && $form_data['category'] == 'Doce') ? 'selected' : '' ?>>Doce</option>
                            <option value="Bebida" <?= (isset($form_data['category']) && $form_data['category'] == 'Bebida') ? 'selected' : '' ?>>Bebida</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Preço <span class="required">*</span></label>
                        <input type="number" 
                               step="0.01" 
                               min="0"
                               max="99999.99"
                               name="price" 
                               id="price" 
                               placeholder="Ex: 45,90"
                               value="<?= safeOutput($form_data['price'] ?? '') ?>"
                               class="<?= isset($form_errors[0]) && strpos($form_errors[0], 'Preço') !== false ? 'input-error' : '' ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="photo">Imagem (upload)</label>
                        <input type="file" name="photo" id="photo" accept="image/*">
                        <small>Formatos: JPG, PNG, GIF, WebP. Máx: 5MB</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="photo_url">URL da imagem</label>
                        <input type="url" 
                               name="photo_url" 
                               id="photo_url" 
                               placeholder="https://exemplo.com/imagem.jpg"
                               value="<?= safeOutput($form_data['photo_url'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="form-group full-width">
                    <label for="description">Descrição</label>
                    <textarea name="description" 
                              id="description" 
                              rows="3" 
                              maxlength="500"
                              placeholder="Descreva ingredientes, tamanho, etc. (opcional)"><?= safeOutput($form_data['description'] ?? '') ?></textarea>
                    <div class="char-counter" id="descCounter">0/500</div>
                </div>
                
                <button type="submit" name="add_product" class="btn btn-large">
                    <i class="fas fa-save"></i> Salvar Produto
                </button>
            </form>
        </div>
        <?php endif; ?>

        <div class="products-section">
            <h3><i class="fas fa-list"></i> Produtos cadastrados</h3>
            
            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-utensils" style="font-size: 3rem; color: #d4a373; margin-bottom: 20px;"></i>
                    <p>Nenhum produto cadastrado ainda.</p>
                    <p>Use o formulário acima para adicionar seu primeiro produto.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nome</th>
                                <th>Categoria</th>
                                <th>Preço</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                            <tr>
                                <td class="table-photo">
                                    <?php if (!empty($p['photo'])): ?>
                                        <?php 
                                        // Verifica se é URL ou arquivo local
                                        $photoSrc = filter_var($p['photo'], FILTER_VALIDATE_URL) 
                                            ? safeOutput($p['photo']) 
                                            : UPLOAD_DIR . safeOutput($p['photo']);
                                        ?>
                                        <img src="<?= $photoSrc ?>" 
                                             alt="<?= safeOutput($p['name']) ?>" 
                                             class="product-thumb"
                                             loading="lazy"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="no-photo" style="display: none;">
                                            <i class="fas fa-image"></i> Erro
                                        </div>
                                    <?php else: ?>
                                        <div class="no-photo">
                                            <i class="fas fa-image"></i> Sem foto
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= safeOutput($p['name']) ?></strong></td>
                                <td><?= safeOutput($p['category'] ?: '—') ?></td>
                                <td class="table-price">R$ <?= number_format($p['price'], 2, ',', '.') ?></td>
                                <td>
                                    <span class="status-badge <?= $p['active'] ? 'active' : 'inactive' ?>">
                                        <?= $p['active'] ? 'Ativo' : 'Inativo' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="?id=<?= $menu_id ?>&toggle=<?= $p['id'] ?>" 
                                           class="btn-toggle <?= $p['active'] ? 'active' : '' ?>"
                                           title="<?= $p['active'] ? 'Marcar como indisponível' : 'Marcar como disponível' ?>">
                                            <?php if ($p['active']): ?>
                                                <i class="fas fa-toggle-on"></i> Indisponível
                                            <?php else: ?>
                                                <i class="fas fa-toggle-off"></i> Disponível
                                            <?php endif; ?>
                                        </a>
                                        <a href="?id=<?= $menu_id ?>&delete=<?= $p['id'] ?>" 
                                           class="btn-delete"
                                           onclick="return confirm('Tem certeza que deseja excluir <?= safeOutput(addslashes($p['name'])) ?>?');">
                                            <i class="fas fa-trash-alt"></i> Excluir
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="table-hint">
                    <i class="fas fa-info-circle"></i> 
                    Itens marcados como indisponíveis continuam visíveis para os clientes, mas esmaecidos e com aviso de indisponibilidade.
                </p>
            <?php endif; ?>

            <!-- Botão de visualização -->
            <div style="text-align: center; margin-top: 30px;">
                <a href="clientevisu.php?id=<?= $menu_id ?>" target="_blank" class="btn btn-large">
                    <i class="fas fa-eye"></i> Visualizar Cardápio Completo
                </a>
                <p style="margin-top: 10px; color: #5d4037;">
                    <i class="fas fa-mobile-alt"></i> Veja como seus clientes verão o cardápio.
                </p>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> Cardápio Ágil. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
        // Contador de caracteres
        document.addEventListener('DOMContentLoaded', function() {
            // Contador para nome
            const nameInput = document.getElementById('name');
            const nameCounter = document.getElementById('nameCounter');
            if (nameInput && nameCounter) {
                nameCounter.textContent = nameInput.value.length + '/100';
                nameInput.addEventListener('input', function() {
                    nameCounter.textContent = this.value.length + '/100';
                });
            }
            
            // Contador para descrição
            const descInput = document.getElementById('description');
            const descCounter = document.getElementById('descCounter');
            if (descInput && descCounter) {
                descCounter.textContent = descInput.value.length + '/500';
                descInput.addEventListener('input', function() {
                    descCounter.textContent = this.value.length + '/500';
                });
            }
            
            // Validação do formulário
            const form = document.getElementById('productForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const name = document.getElementById('name').value.trim();
                    const price = document.getElementById('price').value;
                    
                    let errors = [];
                    
                    if (!name) {
                        errors.push('Nome do produto é obrigatório.');
                    }
                    
                    if (!price || parseFloat(price) < 0) {
                        errors.push('Preço inválido.');
                    }
                    
                    if (errors.length > 0) {
                        e.preventDefault();
                        alert(errors.join('\n'));
                    }
                });
            }
        });
    </script>
    <script src="script.js"></script>
</body>
</html>