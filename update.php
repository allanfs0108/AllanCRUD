<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';
try {
    if($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método inválido");

    $id = $_POST['id'] ?? null;
    $title = $_POST['title'] ?? null;
    $author = $_POST['author'] ?? null;
    $year = $_POST['year'] ?? null;
    $category = $_POST['category'] ?? '';
    $available = $_POST['available'] ?? 1;

    if(!$id || !$title || !$author || !$year) throw new Exception("Todos os campos obrigatórios");

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, year=?, category=?, available=? WHERE id=?");
    $stmt->bind_param("ssisii", $title, $author, $year, $category, $available, $id);

    if($stmt->execute()){
        $_SESSION['message'] = "Livro atualizado com sucesso!";
        $_SESSION['message_type'] = "primary";
    } else {
        throw new Exception("Erro ao atualizar livro: " . $stmt->error);
    }
} catch(Exception $e){
    $_SESSION['message'] = $e->getMessage();
    $_SESSION['message_type'] = "danger";
} finally {
    $stmt->close();
    $conn->close();
    header("Location: index.php");
    exit();
}
?>