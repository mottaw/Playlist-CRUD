<?php
require_once 'init.php';
$faixas = readAll($pdo, 'faixas');

if ($_POST){
    // parei aq
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayBucha</title>
</head>
<body>
    <h1>Playlist Legal</h1>

    <table method='POST'>

        <?php foreach($faixas as $faixa): ?>
        <tr>
            <td>ID: <?=$faixa['id']?></td>
            <td>Artista: <?=$faixa['artista']?></td>
            <td>Titulo: <?=$faixa['titulo']?></td>
            <form method='POST'>
                <td><button type='submit' name='acao' value='editar'>edit</button></td>
                <td><button type='submit' name='acao' value='deletar'>delete</button></td>
            </form>
        </tr>
    
        <?php endforeach; ?>

    </table>

    <a href="newSong.php"><button>Adiconar</button></a>

</body>
</html>