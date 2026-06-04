<?php require_once 'config.php';

// Captura o plano via URL (se existir)
$plano_selecionado = $_GET['plano'] ?? 'gratis';
if (!in_array($plano_selecionado, ['gratis', 'vitalicio'])) {
    $plano_selecionado = 'gratis';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $company_name = trim($_POST['company_name']);
    $cnpj = trim($_POST['cnpj']); // Pega o CNPJ do formulário
    $plan = $_POST['plan']; // 'gratis' ou 'vitalicio'
    $start_date = date('Y-m-d');

    // Debug - remova depois de testar
    // var_dump($cnpj); exit;

    try {
        $stmt = $pdo->prepare("INSERT INTO users (email, password, company_name, cnpj, plan, start_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$email, $password, $company_name, $cnpj, $plan, $start_date]);

        $_SESSION['cadastro_sucesso'] = "Cadastro realizado! Faça login para continuar.";
        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000 || strpos($e->getMessage(), '1062') !== false) {
            $error = "Este e-mail já está cadastrado. <a href='login.php'>Faça login</a> ou use outro e-mail.";
        } else {
            $error = "Erro ao cadastrar: " . $e->getMessage(); // Mostra o erro real
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Cardápio Ágil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container form-container">
        <div class="form-logo">
            <img src="logo2.png" alt="Cardápio Ágil" class="form-logo-img">
        </div>
        <h2>Criar conta</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="email" name="email" placeholder="E-mail" required>
            <input type="password" name="password" placeholder="Senha" required>
            <input type="text" name="company_name" placeholder="Nome da empresa" required>
            <input type="text" name="cnpj" placeholder="CNPJ" required>

            <!-- Campo oculto com o plano selecionado -->
            <input type="hidden" name="plan" value="<?= htmlspecialchars($plano_selecionado) ?>">

            <div class="plan-summary">
                <p><i class="fas fa-check-circle" style="color: #2ecc71;"></i> Plano selecionado: <strong><?= $plano_selecionado == 'gratis' ? 'Grátis' : 'Vitalício' ?></strong></p>
                <?php if ($plano_selecionado == 'gratis'): ?>
                    <small>Até 15 produtos, 1 cardápio.</small>
                <?php else: ?>
                    <small>Produtos ilimitados, até 3 cardápios.</small>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn">Cadastrar</button>
        </form>
        <p>Já tem conta? <a href="login.php">Faça login</a></p>
        <p><a href="planos.php"><i class="fas fa-arrow-left"></i> Escolher outro plano</a></p>
    </div>
</body>
</html>