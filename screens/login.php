<?php
session_start();
$mensagem = $_SESSION['mensagem'] ?? NULL;
$_SESSION['mensagem'] = NULL;

$cor = $_SESSION['cor'] ?? NULL;
$_SESSION['cor'] = NULL;



?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="../assets/css/signin.css" rel="stylesheet">
</head>

<body class="text-center">
    <main class="form-signin">
        <form action="" method="post">
            <h1 class="h3 mb-3 fw-normal">Logar Senac - Blog</h1>

            <div class="form-floating">
                <input type="email" class="form-control"
                    placeholder="name@email.com"
                    name="txtEmail"
                    id="floatingInput">
                <label for="floatingInput">Email</label>
            </div>

            <div class="form-floating">
                <input type="password" class="form-control"
                    placeholder="****"
                    name="txtSenha"
                    id="floatingPassword">
                <label for="floatingPassword">Senha</label>
            </div>

            <button type="submit" class="w-100 btn btn-lg btn-primary mb-2">Logar</button>


        </form>
        <div>
            <?php if (isset($mensagem)) {?>
                <p class="alert <?= $cor ?> mt-2"><?= $mensagem?></p>
                
                <?php } 
            
            ?>
        </div>

        <a class="link n-6" aria-current="page" href="./cadastrar.php">Faça o seu cadastro</a>

        <p class="mt-5 nb-3 text-muted">&copy; Turma 202400005 2025</p>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>