<?php
include("conexao.php");

$nome     = $_POST["nome"];
$pet      = $_POST["pet"];
$raca     = $_POST["raca"];
$telefone = $_POST["telefone"];

if ($nome == "" || $pet == "" || $raca == "" || $telefone == "") {
    echo "Preencha todos os campos!";
} else {
    $sql = "INSERT INTO clientes_pet (NOME, PET, RACA, TELEFONE)
            VALUES ('$nome', '$pet', '$raca', '$telefone')";
    mysqli_query($conexao, $sql);
    header("Location: listar.php");
    exit();
}
?>
