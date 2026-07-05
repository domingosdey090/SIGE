<?php 
    session_start();

    if(!isset($_SESSION['estudante_id'])){
        header('Location: login_estudante.php');
    }

     require_once '../../conexao.php';

    $pesquisa = $_GET['pesquisa'] ?? ''; 
    $comando_pesquisa ="SELECT * FROM calendario WHERE disciplina LIKE :pesquisa";
    $stmt1 = $conexao->prepare($comando_pesquisa);
    $stmt1 -> bindValue(':pesquisa', $pesquisa);
    $stmt1 -> execute();
    $estudantes = $stmt1->fetchAll(PDO::FETCH_ASSOC);
    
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
    <link rel="stylesheet" href="../css/calendario.css">
</head>
<body>
    <div class="layout">
            <aside class="sidebar">
                <div class="brand">Sistema Escolar</div>
                <nav class="menu">
                    <a href="../area_estudante.php">Início</a>
                    <a href="calendario.php" class="active">Calendário</a>
                </nav>
            </aside>

            <div class="main-area">
                <header class="topbar">
                    <div class="topbar-title">Calendário das Provas</div>
                    <div class="user-area">Olá, <span class="user-name"><?= $_SESSION['estudante_nome'] ?></span> <a class="logout" href="../logout_estudante.php">Sair</a></div>
                </header>

                <main class="content">
                    <section class="table-wrap">
                        <form action="calendario.php">
                            <h3>Gestão de Sistemas Informáticos</h3>
                            <input class="search" name="pesquisa" placeholder="Pesquisar por nome ou número...">
                        </form>
                        <table class="data-table">
                            <thead>
                                <tr><th>Disciplina</th><th>Data</th><th>Horário</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($estudantes as $estudantes):?>
                                    <tr>
                                        <td><?= htmlspecialchars($estudantes['disciplina']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['data']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['horario']) ?></td>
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