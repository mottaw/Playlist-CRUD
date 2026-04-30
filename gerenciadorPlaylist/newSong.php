<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php 
require_once 'init.php';

// variaveis com valor vazio
if ($_POST){
    $novaFaixa = [
        'titulo' => $_POST['titulo'],
        'artista' => $_POST['artista'],
        'genero' => $_POST['genero']
    ];

    create($pdo, 'faixas', $novaFaixa);
    header("Location: index.php");
}
 ?>
<body>

    <form method="POST">
        Nome: <input type="text" name="titulo">
        Titulo: <input type="text" name="artista">
        Genero: <input type="text" name="genero">

        <button method="submit">Salvar</button>
    </form>
    
</body>
</html>