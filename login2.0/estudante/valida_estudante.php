<?php 
    session_start();
    
    require('../conexao.php');

    $nome = $_POST['nome'] ?? '';
    $numero = $_POST['numero'] ?? '';

    $sql = "SELECT id, numero FROM estudantes WHERE nome = :nome LIMIT 1";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(":nome", $nome);
    $stmt->execute();

    if ($stmt->rowCount() > 0){//*rowCount() -> para contar as linhas do select
        $dados = $stmt->fetch(PDO::FETCH_ASSOC); //* trazer os valores no formato de arry

        if($numero == $dados['numero']){
            $_SESSION['estudante_id'] = $dados['id'];
            $_SESSION['estudante_nome'] = $nome;
            header('Location: area_estudante.php');
            exit();
        }else{
            $_SESSION['erro_login'] = "<p style='color:red'>Senha Incorreta </p>";
            header('Location: login_estudante.php');
            exit();
        }
    } else{
        $_SESSION['erro_login'] = "<p style='color:red'>Usuário não encontrado!</p>";
        header('Location: login_estudante.php');
        exit();
    }
?>