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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Livros</title>
    <link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
</head>
<body style="background-color: black;">
<div class="container mt-4">
    <!-- Botão Voltar -->
    <a href="index.php" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Voltar
    </a>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-book"></i> Lista de Livros</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th><a href="Harry Potter.php"><img src="Harry Potter.webp" alt="" width="180px"></a></th>
                        <th><img src="PercY JAck.jpg" alt="" width="180px"></th>
                        <th><img src="Senhor.jpg" alt="" width="175px"></th>
                        <th><img src="Olimpiano.jpg" alt="" width="180px"></th>
                        <th><img src="Narnia.jpg" alt="" width="180px"></th>
                    </tr>
                </thead>
                <thead class="thead-dark">
                    <tr>
                        <th><img src="Banana.jpg" alt="" width="180px"></th>
                        <th><img src="Hobbit.jpg" alt="" width="180px"></th>
                        <th><img src="Maldição.jpg" alt="" width="175px"></th>
                        <th><img src="DIa de cão.jpg" alt="" width="180px"></th>
                        <th><img src="Rodrick.jpg" alt="" width="180px"></th>
                    </tr>
                </thead>
                <thead class="thead-dark">
                    <tr>
                        <th><img src="Ordem.jpg" alt="" width="180px"></th>
                        <th><img src="Morte.jpg" alt="" width="180px"></th>
                        <th><img src="Oca.jpg" alt="" width="175px"></th>
                        <th><img src="deuses.jpg" alt="" width="180px"></th>
                        <th><img src="estrada.jpg" alt="" width="180px"></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
</body>
</html>