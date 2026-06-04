<?php require_once 'config.php';
requireLogin();
$menu_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM menus WHERE id = ?");
$stmt->execute([$menu_id]);
$menu = $stmt->fetch();

if (!$menu) {
    die("Cardápio não encontrado.");
}

$stmt = $pdo->prepare("SELECT company_name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$company_name = $user ? $user['company_name'] : 'Empresa';

$url = SITE_URL . "clientevisu.php?id=$menu_id";
$qrUrl = "https://quickchart.io/qr?text=" . urlencode($url) . "&size=300";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code - Cardápio Ágil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
       
        @media print {
            @page {
                margin: 0;
                size: auto;
            }
            
            body {
                margin: 0;
                padding: 0;
                background: white;
            }
            
            .container,
            .navbar,
            footer,
            .no-print {
                display: none !important;
                visibility: hidden !important;
                height: 0 !important;
                width: 0 !important;
                opacity: 0 !important;
                position: absolute !important;
                left: -9999px !important;
            }
            
            .print-only {
                display: block !important;
                visibility: visible !important;
                position: relative !important;
                left: auto !important;
                top: auto !important;
                width: 100% !important;
                height: auto !important;
                opacity: 1 !important;
                text-align: center;
                padding: 20px;
                margin: 0;
                background: white;
            }
            
            .print-only * {
                visibility: visible !important;
                display: block !important;
            }
            
            .print-only .company-name {
                font-family: 'Poppins', Arial, sans-serif;
                font-size: 28px;
                font-weight: 700;
                color: #000;
                margin-bottom: 15px;
                text-align: center;
            }
            
            .print-only .menu-name {
                font-family: 'Poppins', Arial, sans-serif;
                font-size: 20px;
                color: #333;
                margin-bottom: 30px;
                text-align: center;
            }
            
            .print-only .qr-image {
                margin: 20px auto;
                max-width: 300px;
                text-align: center;
            }
            
            .print-only .qr-image img {
                max-width: 100%;
                height: auto;
                display: block;
                margin: 0 auto;
            }
            
            .print-only .print-instruction {
                font-family: 'Poppins', Arial, sans-serif;
                font-size: 16px;
                color: #666;
                margin-top: 25px;
                text-align: center;
            }
        }
        
        @media screen {
            .print-only {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container no-print">
        <div class="qr-wrapper">
            <h1 class="qr-title"><i class="fas fa-qrcode"></i> QR Code do Cardápio</h1>
            <p class="qr-subtitle">Aponte a câmera do celular para o código abaixo</p>

            <div class="qr-image">
                <img src="<?= $qrUrl ?>" alt="QR Code do cardápio <?= htmlspecialchars($menu['name']) ?>">
            </div>

            <div class="qr-link">
                <i class="fas fa-link"></i>
                <a href="<?= $url ?>" target="_blank"><?= $url ?></a>
            </div>

            <div class="qr-actions">
                <a href="dashboard.php" class="btn-qr btn-back">
                    <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
                </a>
                <button onclick="window.print()" class="btn-qr btn-print">
                    <i class="fas fa-print"></i> Imprimir QR Code
                </button>
            </div>

            <p class="qr-note">
                <i class="fas fa-info-circle"></i> Este QR Code leva diretamente ao seu cardápio digital. 
                Ao imprimir, apenas o QR Code e o nome da empresa serão exibidos.
            </p>
        </div>
    </div>

    <div class="print-only">
        <div class="company-name"><?= htmlspecialchars($company_name) ?></div>
        <div class="menu-name"><?= htmlspecialchars($menu['name']) ?></div>
        <div class="qr-image">
            <img src="<?= $qrUrl ?>" alt="QR Code">
        </div>
        <div class="print-instruction">
            Aponte a câmera do seu celular para acessar o cardápio digital
        </div>
    </div>
</body>
</html>