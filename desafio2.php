<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação de Média</title>
</head>
<body>
    <h2>Verificação de Média</h2>
    <form method="post" action="">
        <label for="nota1">Nota 1:</label>
        <input type="number" name="nota1" id="nota1" required><br>
        <label for="nota2">Nota 2:</label>
        <input type="number" name="nota2" id="nota2" required><br>
        <label for="nota3">Nota 3:</label>
        <input type="number" name="nota3" id="nota3" required><br>
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required><br>

        <input type="submit" value="Calcular Média">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        $nome = $_POST["nome"];
        $n1 = $_POST["nota1"];
        $n2 = $_POST["nota2"];
        $n3 = $_POST["nota3"];
        
        $media = ($n1 + $n2 + $n3) /3;

        $resultado = ($media >=7 ) ? "Acima do esperado" : "Abaixo do esperado";

        echo "<h3> Aluno: $nome</h3>";
        echo "<p>Média: " . number_format($media, 2, ',' ,'.') . "</p>";
        echo "<p>Status: $resultado</p>";


	
    }

    ?>
</body>
</html>

