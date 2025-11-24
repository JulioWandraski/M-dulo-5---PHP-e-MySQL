<?php
// ==========================================
//  Funções essenciais usadas no login
// ==========================================
function limparInput($dados) {
    return htmlspecialchars(trim($dados), ENT_QUOTES, 'UTF-8');
}

function obterMensagem() {
    if (isset($_GET['msg_tipo']) && isset($_GET['msg'])) {
        return [
            'tipo' => limparInput($_GET['msg_tipo']),
            'mensagem' => limparInput($_GET['msg'])
        ];
    }
    return null;
}

$mensagem = obterMensagem();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- ================================
         CSS Interno — 100% no mesmo arquivo
    ================================== -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e9ecef;
            margin: 0;
            padding: 0;
        }

        .login-container {
            width: 350px;
            margin: 80px auto;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 10px #0002;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #bbb;
            border-radius: 5px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        /* MENSAGENS */
        .msg {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }
        .sucesso { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .erro    { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .aviso   { background: #fff3cd; color: #856404; border-left: 4px solid #ffc107; }
        .info    { background: #d1ecf1; color: #0c5460; border-left: 4px solid #17a2b8; }

        .link-cadastro {
            margin-top: 15px;
            text-align: center;
        }

        .link-cadastro a {
            color: #007bff;
            font-weight: bold;
            text-decoration: none;
        }

        .link-cadastro a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="login-container">

    <h2>Login</h2>

    <!-- Exibe mensagens -->
    <?php if ($mensagem): ?>
        <div class="msg <?php echo $mensagem['tipo']; ?>">
            <?php echo $mensagem['mensagem']; ?>
        </div>
    <?php endif; ?>

    <!-- Formulário -->
    <form method="POST" action="processa_login.php">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <button type="submit">Entrar</button>
    </form>

    <!-- Link para criar conta -->
    <div class="link-cadastro">
        <a href="login_cadastrar.php">➕ Criar nova conta</a>
    </div>

</div>

</body>
</html>
