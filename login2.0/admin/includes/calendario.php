<?php 
    session_start();

    if(!isset($_SESSION['usuario_id'])){
        header('Location: login.php');
    }

     require_once '../../conexao.php';

    $pesquisa = $_GET['pesquisa'] ?? ''; 
    $comando_pesquisa ="SELECT * FROM calendario WHERE disciplina LIKE :pesquisa";
    $stmt = $conexao->prepare($comando_pesquisa);
    $stmt -> bindValue(':pesquisa', $pesquisa);
    $stmt -> execute();

    $estudantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $sql ="SELECT * FROM calendario ORDER BY disciplina ASC";
    $stmt = $conexao -> prepare($sql);
    $stmt ->execute();

    $estudantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendário</title>
    <link rel="stylesheet" href="../css/remover.css">
</head>
<body>
    <div class="layout">
            <aside class="sidebar">
                <div class="brand">Sistema Escolar</div>
                <nav class="menu">
                    <a href="../restrita.php">Início</a>
                    <a href="adicionar.php">Adicionar Estudante</a>
                    <a href="remover.php">Remover e Editar</a>
                    <a href="calendario.php" class="active">Calendário</a>
                </nav>
            </aside>

            <div class="main-area">
                <header class="topbar">
                    <div class="topbar-title">Calendário das Provas</div>
                    <div class="user-area">Olá, <span class="user-name"><?= $_SESSION['usuario_nome'] ?></span> <a class="logout" href="../logout.php">Sair</a></div>
                </header>

                <main class="content">
                    <section class="table-wrap">
                        <form action="calendario.php">
                            <h3>Gestão de Sistemas Informáticos</h3>
                            <input class="search" name="pesquisa" placeholder="Pesquisar por nome ou número...">
                        </form>
                        <table class="data-table">
                            <thead>
                                <tr><th>Disciplina</th><th>Data</th><th>Horário</th><th colspan="2">Opções</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($estudantes as $estudantes):?>
                                    <tr>
                                        <td><?= htmlspecialchars($estudantes['disciplina']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['data']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['horario']) ?></td>
                                        <td>
                                            <a href="#editar.php"><span class="tag">Editar</span></a>
                                        </td>
                                        <td>
                                            <a href="#remover.php"><span class="tag">Remover</span></a>
                                        </td>
                                    </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </section>
                </main>
            </div>
    </div>
</body>
</html>