<?php
include("conexao.php");

$id       = $_POST["id"];
$nome     = $_POST["nome"];
$pet      = $_POST["pet"];
$raca     = $_POST["raca"];
$telefone = $_POST["telefone"];

$sql = "UPDATE clientes_pet SET
        NOME='$nome',
        PET='$pet',
        RACA='$raca',
        TELEFONE='$telefone'
        WHERE ID=$id";

mysqli_query($conexao, $sql);
header("Location: listar.php");
exit();
?>
