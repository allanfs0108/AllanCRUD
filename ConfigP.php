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

<body style="background-color: #1a1818ff;">
    <div class="container mt-4">
        <!-- Botão Voltar -->
        <a href="index.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><img src="eng.webp" alt="" width="30px">Configurações</h4>
            </div>
            <div class="container p-4">
                <h3>Editar Configurações</h3>
                <form action="indexP.php" method="POST">
                    <input type="hidden" name="id" value="<?= $book['id'] ?>">
                    <div class="form-group">
                        <input type="text" name="title" class="form-control" placeholder="Modo Claro">
                        <select name="available" class="form-control">
                            <option value="1">Escuro</option>
                            <option value="0">Claro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="text" name="author" class="form-control" placeholder="Economia de Energia">
                        <select name="available" class="form-control">
                            <option value="1">Ativar</option>
                            <option value="0">Desativar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="text" name="category" class="form-control" placeholder="Assistência do Site">
                        <select name="available" class="form-control">
                            <option value="1">Disponível</option>
                            <option value="0">Indisponível</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="text" name="category" class="form-control" placeholder="Notificações">
                        <select name="available" class="form-control">
                            <option value="1">Ativar</option>
                            <option value="0">Desativar</option>
                        </select>
                    </div>
                    <a href="index.php" class="btn btn-secondary"><button type="submit" class="btn btn-success" style="background-color: rgba(110, 183, 231, 1); border: rgba(231, 110, 110, 1);">Atualizar Configurações</button></a>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
</body>

</html>