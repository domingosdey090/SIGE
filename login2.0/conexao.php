<?php 
$host = "localhost";
$dbname = "sistema_login";
$charset = "utf8mb4";
$user = "root";
$pass = "";
    try{
    $conexao = new PDO("mysql:host=$host;dbname=$dbname;charset=$charset","$user","$pass");
    }
    catch(PDOException $erro){
        echo"Erro com o banco de dados: " .$erro->getMessage();
    }
    catch(Exception $erro){
        echo"Erro com o genérico: " .$erro->getMessage();
    }

?>
