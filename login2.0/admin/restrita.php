<?php 
    session_start();

    if(!isset($_SESSION['usuario_id'])){
        header('Location: login.php');
    }

    include '../conexao.php';
    
    //Função Pesquisar
    $pesquisa = $_GET['pesquisa'] ?? ''; 
    $comando_pesquisa ="SELECT * FROM estudantes WHERE numero LIKE :pesquisa OR nome LIKE :pesquisa ORDER BY nome ASC";
    $stmt = $conexao->prepare($comando_pesquisa);
    $stmt -> bindValue(':pesquisa', "%pesquisa%");
    $stmt -> execute();
    $estudantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    //Função para trazer todos
    $sql ="SELECT * FROM estudantes ORDER BY nome ASC";
    $stmt = $conexao -> prepare($sql);
    $stmt ->execute();

    $estudantes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //Função contagem de Aprovados
    $contagem_aprovados ="SELECT COUNT(*) AS total_aprovados FROM estudantes WHERE estado = 'Aprovado'";
    $stmt = $conexao->prepare($contagem_aprovados);
    $stmt -> execute();
    $aprovados = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_aprovados = $aprovados['total_aprovados'];

    //Função contagem de Reprovados
    $contagem_reprovados ="SELECT COUNT(*) AS total_reprovados FROM estudantes WHERE estado = 'Reprovado'";
    $stmt = $conexao->prepare($contagem_reprovados);
    $stmt -> execute();
    $reprovados = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_reprovados = $reprovados['total_reprovados'];

    //Função contagem de Recurso
    $contagem_recurso ="SELECT COUNT(*) AS total_recurso FROM estudantes WHERE estado = 'Recurso'";
    $stmt = $conexao->prepare($contagem_recurso);
    $stmt -> execute();
    $recursos = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_recurso = $recursos['total_recurso'];

    //Função contagem de Pendentes
    $contagem_pendentes ="SELECT COUNT(*) AS total_pendentes FROM estudantes WHERE estado = 'Pendente'";
    $stmt = $conexao->prepare($contagem_pendentes);
    $stmt -> execute();
    $pendentes = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_pendentes = $pendentes['total_pendentes'];

    //Função contagem de Cadastros
    $contagem_cadastrados ="SELECT COUNT(*) AS total_cadastrados FROM estudantes";
    $stmt = $conexao->prepare($contagem_cadastrados);
    $stmt -> execute();
    $cadastrados = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_cadastrados = $cadastrados['total_cadastrados'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Área Restrita</title>
        <link rel="stylesheet" href="css/restrita.css">
</head>
<body>
        <div class="layout">
            <aside class="sidebar">
                <div class="brand">Sistema Escolar</div>
                <nav class="menu">
                    <a href="#" class="active">Início</a>
                    <a href="includes/adicionar.php">Adicionar Estudante</a>
                    <a href="includes/remover.php">Remover e Editar</a>
                    <a href="includes/calendario.php">Calendário</a>
                </nav>
            </aside>

            <div class="main-area">
                <header class="topbar">
                    <div class="topbar-title">Painel Geral</div>
                    <div class="user-area">Olá, <span class="user-name"><?= $_SESSION['usuario_nome'] ?></span> <a class="logout" href="logout.php">Sair</a></div>
                </header>

                <main class="content">
                    <section class="cards">
                        <article class="card">
                            <div class="card-title">Total Recursos</div>
                            <div class="card-value"><?php echo $total_recurso;?></div>
                        </article>
                        <article class="card">
                            <div class="card-title">Aprovados</div>
                            <div class="card-value approved"><?php echo $total_aprovados;?></div>
                        </article>
                        <article class="card">
                            <div class="card-title">Reprovados</div>
                            <div class="card-value rejected"><?php echo $total_reprovados;?></div>
                        </article>
                        <article class="card">
                            <div class="card-title">Aguardam Nota</div>
                            <div class="card-value warning"><?php echo $total_pendentes;?></div>
                        </article>
                        <article class="card">
                            <div class="card-title">Alunos Cadastrados</div>
                            <div class="card-value"><?php echo $total_cadastrados;?></div>
                        </article>
                    </section>

                    <section class="stats">
                        <h3>Distribuição de Resultados</h3>
                        <div class="bar-list">
                            <div class="bar-row"><span class="label">Aprovados</span><div class="bar"><div class="bar-fill approved" style="width:33%"></div></div></div>
                            <div class="bar-row"><span class="label">Reprovados</span><div class="bar"><div class="bar-fill rejected" style="width:50%"></div></div></div>
                            <div class="bar-row"><span class="label">Sem Nota</span><div class="bar"><div class="bar-fill waiting" style="width:17%"></div></div></div>
                        </div>
                    </section>

                    <section class="table-wrap">
                        <form action="restrita.php" method="GET">
                            <h3>Últimos Cadastros</h3>
                            <input type="text" class="search" name="pesquisa" placeholder="Pesquisar por nome ou número...">
                        </form>
                        <table class="data-table">
                            <thead>
                                <tr><th>Nome</th><th>Nº</th><th>Curso</th><th>Classe</th><th>Turma</th><th>Estado</th><th colspan="3">Disciplinas</th></tr>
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
                                    </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </section>

                </main>
            </div>
        </div>
    <footer>

    </footer>
</body>
</html>