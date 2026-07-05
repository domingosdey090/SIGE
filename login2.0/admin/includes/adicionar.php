<?php 
    session_start();

    if(!isset($_SESSION['usuario_id'])){
        header('Location: login.php');
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Estudante</title>
    <link rel="stylesheet" href="../css/adicionar.css">
</head>
<body>
    <div class="layout">
            <aside class="sidebar">
                <div class="brand">Sistema Escolar</div>
                <nav class="menu">
                    <a href="../restrita.php">Início</a>
                    <a href="adicionar.php" class="active">Adicionar Estudante</a>
                    <a href="remover.php">Remover e Editar</a>
                    <a href="calendario.php">Calendário</a>
                </nav>
            </aside>

            <div class="main-area">
                <header class="topbar">
                    <div class="topbar-title">Adicionar Estudante</div>
                    <div class="user-area">Olá, <span class="user-name"><?= $_SESSION['usuario_nome'] ?></span> <a class="logout" href="../logout.php">Sair</a></div>
                </header>

                <main class="content">
                    <form action="../criar_estudante/criar_estudante.php" method="get">
                        <label for="Nome">Nome</label>
                        <input type="text" name="Nome" placeholder="Nome Completo" required>
                        <label for="N_Matricula">Nº</label>
                        <input type="number" name="N_Matricula" placeholder="Nº de Matrícula..." required>
                        <label for="Curso">Curso</label>
                        <input type="text" name="Curso" placeholder="Digite o  curso..." required>
                        <label for="Classe">Classe</label>
                        <input type="number" name="Classe" placeholder="Apenas dois digitos..." required>
                        <label for="Turma">Turma</label>
                        <input type="text" name="Turma" placeholder="A primeira letra..." required>
                        <label for="Estado">Estado</label>
                        <input type="text" name="Estado" placeholder="Aprovado, Reprovado, Pendente ou Recurso" required>

                        <label for="Disciplina1">Primeira Disciplina</label>
                        <input type="text" name="Disciplina1" placeholder="Primeira Disciplina...">
                        <label for="Disciplina2">Segunda Disciplina</label>
                        <input type="text" name="Disciplina2" placeholder="Segunda Disciplina...">
                        <label for="Disciplina3">Terceira Disciplina</label>
                        <input type="text" name="Disciplina3" placeholder="Terceira Disciplina...">
                        <input type="submit" value="Adicionar">
                    </form>
                </main>
            </div>
    </div>
?>
</body>
</html>