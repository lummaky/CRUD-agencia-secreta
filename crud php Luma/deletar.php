<?php
include 'db.php';

$id = $_GET["id"];
$sql = "DELETE FROM agentes WHERE id = $id";
$conexao->query($sql);
header("Location: index.php");
?>
