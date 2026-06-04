<?php require_once 'config.php';

$success = $_SESSION['cadastro_sucesso'] ?? '';
unset($_SESSION['cadastro_sucesso']); // limpa após exibir

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitização
    $email = sanitizeEmail($_POST['email']);
    $password = $_POST['password']; // Não sanitizar senha
    
    if (!$email) {
        $error = "E-mail inválido.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerar ID da sessão para segurança
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['company_name'] = $user['company_name'];
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT']; // Proteção contra sequestro de sessão
            
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "E-mail ou senha inválidos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cardápio Ágil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-container">
        <!-- Logo centralizada -->
        <div class="form-logo">
            <img src="logo2.png" alt="Cardápio Ágil" class="form-logo-img">
        </div>
        <h2>Login</h2>
        <?php if (isset($error)) echo "<p class='error'>" . safeOutput($error) . "</p>"; ?>
        <?php if ($success) echo "<p class='success'>" . safeOutput($success) . "</p>"; ?>
        <form method="post">
            <input type="email" name="email" placeholder="E-mail" required 
                   value="<?= isset($_POST['email']) ? safeOutput($_POST['email']) : '' ?>">
            <input type="password" name="password" placeholder="Senha" required>
            <button type="submit" class="btn">Entrar</button>
        </form>
        <p>Não tem conta? <a href="registro.php">Cadastre-se</a></p>
    </div>
</body>
</html>