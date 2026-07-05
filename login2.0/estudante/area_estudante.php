<?php 
    session_start();

    if(!isset($_SESSION['estudante_id'])){
        header('Location: login_estudante.php');
    }

    $id = $_SESSION['estudante_id'];

    require_once '../conexao.php';
    
    $sql ="SELECT * FROM estudantes WHERE id = ?";
    $stmt = $conexao -> prepare($sql);
    $stmt ->execute([$id]);

    $estudantes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Área do Estudante</title>
        <link rel="stylesheet" href="css/area_estudante.css">
</head>
<body>
        <div class="layout">
            <aside class="sidebar">
                <div class="brand">Sistema Escolar</div>
                <nav class="menu">
                    <a href="#" class="active">Início</a>
                    <a href="includes/calendario.php">Calendário</a>
                </nav>
            </aside>

            <div class="main-area">
                <header class="topbar">
                    <div class="topbar-title">Painel Geral</div>
                    <div class="user-area">Olá, <span class="user-name"><?= $_SESSION['estudante_nome'] ?></span> <a class="logout" href="logout_estudante.php">Sair</a></div>
                </header>

                <main class="content">

                    <section class="table-wrap">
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