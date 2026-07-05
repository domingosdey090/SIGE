<?php 
    session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style_login.css">
    <title>Login</title>
</head>
<body>
    <header>

    </header>
    <main >
        <form action="valida_estudante.php" method="post">
            Nome Completo: <input class="form-control" type="text" autocomplete="off" name="nome">
            Nº de Matráicula: <input class="form-control" type="password" autocomplete="off" name="numero">
            <button class="btn btn-sm btn-success" type="submit">Entrar</button><br>
            <a href="../admin/login.php">Entrar como adiministrador</a>
        </form>

        <?php 
            if(isset($_SESSION['erro_login'])){
                echo"<p style='color: red;'> " .$_SESSION['erro_login'] . "</p>";
                unset($_SESSION['erro_login']);
            }
        ?>
    </main>
    <footer>

    </footer>
</body>
</html>