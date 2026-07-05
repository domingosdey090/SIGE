<?php 
    session_start();
    
    require('../conexao.php');

    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT id, senha FROM usuarios WHERE usuario = :usuario LIMIT 1";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(":usuario", $usuario);
    $stmt->execute();

    if ($stmt->rowCount() > 0){//*rowCount() -> para contar as linhas do select
        $dados = $stmt->fetch(PDO::FETCH_ASSOC); //* trazer os valores no formato de arry

        if(password_verify($senha, $dados['senha'])){
            $_SESSION['usuario_id'] = $dados['id'];
            $_SESSION['usuario_nome'] = $usuario;
            header('Location: restrita.php');
            exit();
        }else{
            $_SESSION['erro_login'] = "<p style='color:red'>Senha Incorreta </p>";
            header('Location: login.php');
            exit();
        }
    } else{
        $_SESSION['erro_login'] = "<p style='color:red'>Usuário não encontrado!</p>";
        header('Location: login.php');
        exit();
    }
?>