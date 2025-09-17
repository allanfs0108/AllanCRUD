<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

require_once 'conn.php';
$id = $_GET['id'] ?? null;

if(!$id){
    $_SESSION['message'] = "ID do livro não fornecido.";
    $_SESSION['message_type'] = "danger";
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM books WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows != 1){
    $_SESSION['message'] = "Livro não encontrado.";
    $_SESSION['message_type'] = "danger";
    header("Location: index.php");
    exit();
}
$book = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Livro</title>
    <link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
</head>
<body>
<div class="container p-4">
    <h3>Editar Livro</h3>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= $book['id'] ?>">
        <div class="form-group">
            <input type="text" name="title" class="form-control" value="<?= $book['title'] ?>" required>
        </div>
        <div class="form-group">
            <input type="text" name="author" class="form-control" value="<?= $book['author'] ?>" required>
        </div>
        <div class="form-group">
            <input type="number" name="year" class="form-control" value="<?= $book['year'] ?>" required>
        </div>
        <div class="form-group">
            <input type="text" name="category" class="form-control" value="<?= $book['category'] ?>">
        </div>
        <div class="form-group">
            <select name="available" class="form-control">
                <option value="1" <?= $book['available'] ? 'selected' : '' ?>>Disponível</option>
                <option value="0" <?= !$book['available'] ? 'selected' : '' ?>>Indisponível</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success" style="background-color: rgba(110, 183, 231, 1); border: rgba(231, 110, 110, 1);">Atualizar Livro</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>