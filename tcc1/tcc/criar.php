<?php require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM menus WHERE user_id = ?");
$stmt->execute([$user_id]);
$menuCount = $stmt->fetchColumn();

$maxMenus = 3;
if ($menuCount >= $maxMenus) {
    header('Location: dashboard.php?erro=limite');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menu_name = trim($_POST['menu_name']);
    $layout = (int)$_POST['layout'];
    $company_image = '';

    if (isset($_FILES['company_image']) && $_FILES['company_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['company_image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        $destination = UPLOAD_DIR . $filename;
        if (move_uploaded_file($_FILES['company_image']['tmp_name'], $destination)) {
            $company_image = $filename;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO menus (user_id, name, layout, company_image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $menu_name, $layout, $company_image]);
    $menu_id = $pdo->lastInsertId();
    header("Location: gerenciar.php?id=$menu_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Cardápio - Cardápio Ágil</title>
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
                    <li><a href="index.php">Início</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Sair</a></li>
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
        <h2>Criar novo Cardápio</h2>
        <p class="section-description">Siga as etapas abaixo para configurar seu cardápio.</p>

        <div class="progress-bar-container">
            <div class="progress-steps">
                <div class="step active" data-step="1">
                    <div class="step-icon"><i class="fas fa-pencil-alt"></i></div>
                    <span class="step-label">Nome</span>
                </div>
                <div class="step" data-step="2">
                    <div class="step-icon"><i class="fas fa-paint-brush"></i></div>
                    <span class="step-label">Layout</span>
                </div>
                <div class="step" data-step="3">
                    <div class="step-icon"><i class="fas fa-image"></i></div>
                    <span class="step-label">Logo</span>
                </div>
                <div class="progress-line"></div>
                <div class="progress-fill"></div>
            </div>
        </div>

        <form method="post" enctype="multipart/form-data" id="createForm">
            <div class="form-step" id="step1">
                <div class="menu-name-section">
                    <label for="menu_name">Nome do cardápio <span class="required">*</span></label>
                    <input type="text" name="menu_name" id="menu_name" placeholder="Ex: Cardápio do Restaurante Sabor" required>
                    <p class="hint">Esse nome será exibido para seus clientes e no seu painel.</p>
                </div>
                <div class="step-navigation">
                    <button type="button" class="btn btn-next" data-next="2">Próximo <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="form-step" id="step2" style="display: none;">
                <h3 style="margin-bottom: 30px;">Escolha o Layout</h3>
                <div class="layout-preview">
                    
                    <div class="layout-card" data-layout="1">
                        <div class="layout-preview-box">
                            <div class="preview-layout-1-real">
                                <div class="preview-header-logo">
                                    <div class="preview-logo-placeholder">Sua Logo</div>
                                </div>
                                <div class="preview-grid-2col">
                                    <div class="preview-product-card">
                                        <div class="preview-product-img"></div>
                                        <div class="preview-product-info">
                                            <span class="preview-product-name">Pizza Margherita</span>
                                            <span class="preview-product-price">R$ 45,90</span>
                                        </div>
                                    </div>
                                    <div class="preview-product-card">
                                        <div class="preview-product-img"></div>
                                        <div class="preview-product-info">
                                            <span class="preview-product-name">Hambúrguer Artesanal</span>
                                            <span class="preview-product-price">R$ 32,50</span>
                                        </div>
                                    </div>
                                    <div class="preview-product-card">
                                        <div class="preview-product-img"></div>
                                        <div class="preview-product-info">
                                            <span class="preview-product-name">Salada Caesar</span>
                                            <span class="preview-product-price">R$ 28,00</span>
                                        </div>
                                    </div>
                                    <div class="preview-product-card">
                                        <div class="preview-product-img"></div>
                                        <div class="preview-product-info">
                                            <span class="preview-product-name">Suco Natural</span>
                                            <span class="preview-product-price">R$ 12,00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h3>Layout Clássico</h3>
                        <p>Grade com imagens dos produtos. Ideal para destacar fotos e preços.</p>
                        <button type="button" class="btn-select-layout">Selecionar este layout</button>
                        <input type="radio" name="layout" value="1" class="radio-hidden" required>
                    </div>

                    <div class="layout-card" data-layout="2">
                        <div class="layout-preview-box">
                            <div class="preview-layout-2-real">
                                <div class="preview-header-logo">
                                    <div class="preview-logo-placeholder">Sua Logo</div>
                                </div>
                                <div class="preview-category-title">Entradas</div>
                                <div class="preview-list-item">
                                    <div class="preview-item-main">
                                        <span class="preview-item-name">Bruschetta de Tomate</span>
                                        <span class="preview-item-desc">Pão italiano, tomate, manjericão e azeite</span>
                                    </div>
                                    <span class="preview-item-price">R$ 18,90</span>
                                </div>
                                <div class="preview-list-item">
                                    <div class="preview-item-main">
                                        <span class="preview-item-name">Carpaccio</span>
                                        <span class="preview-item-desc">Finas fatias de carne com molho especial</span>
                                    </div>
                                    <span class="preview-item-price">R$ 29,50</span>
                                </div>
                                <div class="preview-category-title">Pratos Principais</div>
                                <div class="preview-list-item">
                                    <div class="preview-item-main">
                                        <span class="preview-item-name">Filé ao Molho Madeira</span>
                                        <span class="preview-item-desc">Acompanha arroz e fritas</span>
                                    </div>
                                    <span class="preview-item-price">R$ 59,90</span>
                                </div>
                                <div class="preview-list-item">
                                    <div class="preview-item-main">
                                        <span class="preview-item-name">Risoto de Camarão</span>
                                        <span class="preview-item-desc">Cremoso com camarões frescos</span>
                                    </div>
                                    <span class="preview-item-price">R$ 67,50</span>
                                </div>
                            </div>
                        </div>
                        <h3>Layout Moderno</h3>
                        <p>Lista elegante com descrições detalhadas. Perfeito para bistrôs.</p>
                        <button type="button" class="btn-select-layout">Selecionar este layout</button>
                        <input type="radio" name="layout" value="2" class="radio-hidden" required>
                    </div>
                </div>
                <div class="step-navigation">
                    <button type="button" class="btn btn-outline btn-prev" data-prev="1"><i class="fas fa-arrow-left"></i> Voltar</button>
                    <button type="button" class="btn btn-next" data-next="3">Próximo <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="form-step" id="step3" style="display: none;">
                <div class="upload-section">
                    <label for="company_image">Logo da sua empresa (opcional):</label>
                    <input type="file" name="company_image" id="company_image" accept="image/*">
                    <p class="hint">Recomendamos uma imagem quadrada (ex: 500x500px).</p>
                </div>
                <div class="step-navigation">
                    <button type="button" class="btn btn-outline btn-prev" data-prev="2"><i class="fas fa-arrow-left"></i> Voltar</button>
                    <button type="submit" class="btn"><i class="fas fa-check"></i> Criar Cardápio</button>
                </div>
            </div>
        </form>
    </main>

    <footer>
        <div class="container">
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const steps = document.querySelectorAll('.step');
            const progressFill = document.querySelector('.progress-fill');
            const formSteps = document.querySelectorAll('.form-step');
            let currentStep = 1;

            function updateProgress(step) {
                steps.forEach((s, index) => {
                    if (index < step) {
                        s.classList.add('active');
                        if (index === step - 1) s.classList.add('current');
                        else s.classList.remove('current');
                    } else {
                        s.classList.remove('active', 'current');
                    }
                });
                const percent = ((step - 1) / (steps.length - 1)) * 100;
                progressFill.style.width = percent + '%';
            }

            
            function showStep(step) {
                formSteps.forEach((s, index) => {
                    s.style.display = (index + 1 === step) ? 'block' : 'none';
                });
                updateProgress(step);
                currentStep = step;
            }

            document.querySelectorAll('.btn-next').forEach(btn => {
                btn.addEventListener('click', function() {
                    const next = parseInt(this.dataset.next);
                    if (currentStep === 1) {
                        const nameInput = document.getElementById('menu_name');
                        if (!nameInput.value.trim()) {
                            alert('Por favor, digite um nome para o cardápio.');
                            return;
                        }
                    }
                    if (currentStep === 2) {
                        const selectedLayout = document.querySelector('input[name="layout"]:checked');
                        if (!selectedLayout) {
                            alert('Por favor, selecione um layout.');
                            return;
                        }
                    }
                    showStep(next);
                });
            });

            document.querySelectorAll('.btn-prev').forEach(btn => {
                btn.addEventListener('click', function() {
                    const prev = parseInt(this.dataset.prev);
                    showStep(prev);
                });
            });

            showStep(1);

            const layoutCards = document.querySelectorAll('.layout-card');
            layoutCards.forEach(card => {
                card.addEventListener('click', function() {
                    layoutCards.forEach(c => c.classList.remove('selected'));
                    this.classList.add('selected');
                    const radio = this.querySelector('input[type="radio"]');
                    if (radio) radio.checked = true;
                });
            });
        });
    </script>
    <script src="script.js"></script>
</body>
</html>