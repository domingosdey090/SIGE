<?php 
    session_start();

    if(!isset($_SESSION['usuario_id'])){
        header('Location: login.php');
    }

    require_once '../../conexao.php';

    $pesquisa = $_GET['pesquisa'] ?? ''; 
    $comando_pesquisa ="SELECT * FROM estudantes WHERE numero LIKE :pesquisa OR nome LIKE :pesquisa ORDER BY nome ASC";
    $stmt = $conexao->prepare($comando_pesquisa);
    $stmt -> bindValue(':pesquisa', $pesquisa);
    $stmt -> execute();

    $estudantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $sql ="SELECT * FROM estudantes ORDER BY nome ASC";
    $stmt = $conexao -> prepare($sql);
    $stmt ->execute();

    $estudantes = $stmt->fetchAll(PDO::FETCH_ASSOC);    

    
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Remover Estudante</title>
    <link rel="stylesheet" href="../css/remover.css">
</head>
<body>
    <div class="layout">
            <aside class="sidebar">
                <div class="brand">Sistema Escolar</div>
                <nav class="menu">
                    <a href="../restrita.php">Início</a>
                    <a href="adicionar.php">Adicionar Estudante</a>
                    <a href="remover.php" class="active">Remover e Editar</a>
                    <a href="calendario.php">Calendário</a>
                </nav>
            </aside>

            <div class="main-area">
                <header class="topbar">
                    <div class="topbar-title">Remover e Editar</div>
                    <div class="user-area">Olá, <span class="user-name"><?= $_SESSION['usuario_nome'] ?></span> <a class="logout" href="../logout.  php">Sair</a></div>
                </header>

                <main class="content">
                    <section class="table-wrap">
                        <form action="remover.php">
                            <h3>Insira o número de matrícula</h3>
                            <input class="search" name="pesquisa" placeholder="Pesquisar por nome ou número...">
                        </form>
                        <table class="data-table">
                            <thead>
                                <tr><th>Nome</th><th>Nº</th><th>Curso</th><th>Classe</th><th>Turma</th><th>Estado</th><th colspan="3">Disciplina</th><th>Opções</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($estudantes as $estudantes):?>
                                    <tr>
                                        <td><?= htmlspecialchars($estudantes['nome']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['numero']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['curso']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['classe']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['turma']) ?></td>
                                        <td>
                                            <?php 
                                                if($estudantes['estado'] == 'Aprovado'){
                                                    echo"<span class='note good'>Aprovado(a)</span>";
                                                }else if($estudantes['estado'] == 'Reprovado'){
                                                    echo"<span class='note bad'>Reprovado(a)</span>";
                                                }else if($estudantes['estado'] == 'Recurso'){
                                                    echo"<span class='note bad'>Recurso(a)</span>";
                                                }else{
                                                    echo"<span classe=''>Pendente</span>";
                                                }
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars($estudantes['disciplina1']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['disciplina2']) ?></td>
                                        <td><?= htmlspecialchars($estudantes['disciplina3']) ?></td>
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