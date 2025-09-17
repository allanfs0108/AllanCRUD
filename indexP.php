<?php
session_start();
if(!isset($_SESSION['user_id'])){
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
<title>Biblioteca</title>
<link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
</head>
<body style="background-color: #242222ff;">
<div class="container">
    <nav class="navbar navbar-light bg-light mb-4">
        <a class="navbar-brand" href="index.php">
            <img src="Livro.png" alt="Logo" width="30" height="30" class="d-inline-block mr-2">
            <span>Biblioteca </span></a>
        <form action="logout.php" method="POST">
            <a href="ConfigP.php">
            <img src="engrenagem.png" alt="" width="30px"></a>
            <button class="btn btn-secondary"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </nav>

    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show">
            <?= $_SESSION['message'] ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>

    <div class="row">
        <!-- Formulário de adicionar livro -->
        <div class="col-md-4">
            <div class="card card-body">
    <form action="save.php" method="POST">
        <div class="form-group">
            <input type="text" name="title" class="form-control" placeholder="Título" required>
        </div>
        <div class="form-group">
            <input type="text" name="author" class="form-control" placeholder="Autor" required>
        </div>
        <div class="form-group">
            <input style="background-color: white; color: black;" type="number" name="year" class="form-control" placeholder="Ano" required>
        </div>
        <div class="form-group">
            <input type="text" name="category" class="form-control" placeholder="Categoria" required>
        </div>
        <div class="form-group">
            <select name="available" class="form-control">
                <option value="1">Disponível</option>
                <option value="0">Indisponível</option>
            </select>
        </div>
        <!-- Botão Adicionar -->
        <button class="btn btn-success btn-block" type="submit" 
                style="background-color: rgba(110, 183, 231, 1); border: none;">
            Adicionar Livro
        </button>
    </form>

    <!-- Botão Ver Livros -->
    <a href="BooksP.php"><button type="button" class="btn btn-secondary btn-block mt-2" 
            onclick="window.location.href='indexP.php'">
        Ver Livros
    </button></a>
</div>
        </div>

        <!-- Tabela de livros -->
        <div class="col-md-8">
            <table class="table table-bordered">
                <thead>
                    <tr style="background-color: black;">
                        <th style="color: black; background-color: white;">ID</th>
                        <th style="color: black; background-color: white;">Título</th>
                        <th style="color: black; background-color: white;">Autor</th>
                        <th style="color: black; background-color: white;">Ano</th>
                        <th style="color: black; background-color: white;">Categoria</th>
                        <th style="color: black; background-color: white;">Disponível</th>
                        <th style="color: black; background-color: white;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM books";
                    $result = $conn->query($query);
                    if($result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['title']}</td>
                                <td>{$row['author']}</td> 
                                <td>{$row['year']}</td>
                                <td>{$row['category']}</td>
                                <td>" . ($row['available'] ? "Sim" : "Não") . "</td>
                                <td>
                                    <a href='edit.php?id={$row['id']}' class='btn btn-info btn-sm'><i class='fas fa-marker'></i></a>
                                    <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'><i class='far fa-trash-alt'></i></a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>Nenhum livro encontrado.</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
</body>
</html>