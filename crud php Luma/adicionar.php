<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codinome = $_POST["codinome"];
    $nivel = $_POST["nivel_acesso"];
    $email = $_POST["email"];

    $sql = "INSERT INTO agentes (codinome, nivel_acesso, email) VALUES ('$codinome', '$nivel', '$email')";
    $conexao->query($sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recrutar Agente</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <h1>➕ Recrutar Novo Agente</h1>
    <form method="POST">
        <input type="text" name="codinome" placeholder="Codinome do Agente" required><br>
        <select name="nivel_acesso" required>
            <option value="">Selecione o nível</option>
            <option value="Infiltrado">Infiltrado</option>
            <option value="Hacker">Hacker</option>
            <option value="Comandante">Comandante</option>
        </select><br>
        <input type="email" name="email" placeholder="Email sigiloso" required><br>
        <button type="submit">Salvar Agente</button>
    </form>
</body>
</html>
