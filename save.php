<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';

try {
    if($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método inválido");

    $title = $_POST['title'] ?? null;
    $author = $_POST['author'] ?? null;
    $year = $_POST['year'] ?? null;
    $category = $_POST['category'] ?? '';
    $available = $_POST['available'] ?? 1;

    if(!$title || !$author || !$year) throw new Exception("Título, Autor e Ano são obrigatórios");

    $stmt = $conn->prepare("INSERT INTO books (title, author, year, category, available) VALUES (?,?,?,?,?)");
    $stmt->bind_param("ssisi", $title, $author, $year, $category, $available);

    if($stmt->execute()){
        $_SESSION['message'] = "Livro adicionado com sucesso!";
        $_SESSION['message_type'] = "success";
    } else {
        throw new Exception("Erro ao adicionar livro: " . $stmt->error);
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
