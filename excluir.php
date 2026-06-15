<?php
include("conexao.php");

$id = $_GET["id"];
$sql = "DELETE FROM clientes_pet WHERE ID=$id";
mysqli_query($conexao, $sql);

header("Location: listar.php");
exit();
?>
