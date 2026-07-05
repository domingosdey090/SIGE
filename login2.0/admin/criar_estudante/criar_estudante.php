<?php 
    session_start();

    if(!isset($_SESSION['usuario_id'])){
        header('Location: login.php');
    }

    require('../../conexao.php');

    $nome = $_GET['Nome'] ?? '';
    $numero_matricula = $_GET['N_Matricula'] ?? '';
    $curso = $_GET['Curso'] ?? '';
    $classe = $_GET['Classe'] ?? '';
    $turma = $_GET['Turma'] ?? '';
    $estado = $_GET['Estado'] ?? '';
    $disciplina1 = $_GET['Disciplina1'] ?? '';
    $disciplina2 = $_GET['Disciplina2'] ?? '';
    $disciplina3 = $_GET['Disciplina3'] ?? '';

    $sql = "INSERT INTO estudantes (nome, numero, curso, classe, turma, estado, disciplina1, disciplina2, disciplina3) VALUES (:nome, :numero, :curso, :classe, :turma, :estado, :disciplina1, :disciplina2, :disciplina3)";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":numero", $numero_matricula);
    $stmt->bindParam(":curso", $curso);
    $stmt->bindParam(":classe", $classe);
    $stmt->bindParam(":turma", $turma);
    $stmt->bindParam(":estado", $estado);
    $stmt->bindParam(":disciplina1", $disciplina1);
    $stmt->bindParam(":disciplina2", $disciplina2);
    $stmt->bindParam(":disciplina3", $disciplina3);

    if($stmt->execute()){
        echo"Usuário criado com sucesso";
        header('Location: ../includes/adicionar.php');
    }else{
        echo"Erro ao criar o Usuário";
        header('Location: ../includes/adicionar.php');
    }