<?php 
    require('../conexao.php');
    
    $usuario = 'Admin';
    $senha_hash = password_hash(password: "123456",algo: PASSWORD_ARGON2I);

    $sql = "INSERT INTO usuarios (usuario, senha) VALUES (:usuario, :senha)";
    $stmt = $conexao->prepare($sql);
    $stmt->bindParam(":usuario", $usuario);
    $stmt->bindParam(":senha", $senha_hash);

    if($stmt->execute()){
        echo"Usuário criado com sucesso";
    } else {
        echo"Erro ao criar o Usuário";
    }
?>

<?php 
           $dados = $p->buscarDados();
           if(count($dados) > 0){

            for($i=0; $i <= count($dados); $i++){
                
            echo"<tr>";
                foreach($dados[$i] as $k => $v){
                    if($k != "id"){
                        echo"<td>".$v."</td>";
                    }
                }
                ?> 
                <td><a href="#">Editar</a><a href="#">Excluir</a><td> 
                <?php 
            echo"</tr>";
                }
            }
        ?>
