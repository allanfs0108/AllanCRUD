<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'conn.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resumo do Livro</title>
    <link rel="stylesheet" href="https://bootswatch.com/4/darkly/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
    <a href="BooksP.php" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
    <h1>Harry Potter e a Pedra Filosofal</h1>
    <div class="d-flex align-items-start">
    <img src="Harry Potter.webp" alt="" class="img-fluid mr-4" style="max-width: 250px;">
    <div>
        <h3>Sinopse</h3>
        <h5>
            Harry Potter é um garoto órfão que vive com seus tios mal-humorados e seu primo mimado, sem saber que é famoso no mundo da magia. No seu 11º aniversário, ele descobre que é um bruxo e recebe uma carta convidando-o para estudar na Escola de Magia e Bruxaria de Hogwarts. Lá, Harry faz amigos leais, como Hermione Granger e Rony Weasley, e enfrenta desafios mágicos, aprendendo sobre sua própria história e o misterioso assassinato de seus pais. Ao mesmo tempo, ele descobre a existência de Voldemort, o bruxo das trevas que tentou matá-lo quando era bebê. Entre feitiços, aventuras e enigmas, Harry se vê diante de um segredo antigo: a Pedra Filosofal, que guarda poderes extraordinários, e precisa impedir que caia nas mãos erradas.
        </h5>
    </div>
</div>
</div>

   </div>
</body>
</html>