<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';
$id = $_GET['id'] ?? null;

if(!$id){
    $_SESSION['message'] = "ID do livro não fornecido.";
    $_SESSION['message_type'] = "danger";
    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("DELETE FROM books WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
    $_SESSION['message'] = "Livro deletado com sucesso!";
    $_SESSION['message_type'] = "danger";
} else {
    $_SESSION['message'] = "Erro ao deletar livro: " . $stmt->error;
    $_SESSION['message_type'] = "danger";
}
$stmt->close();
$conn->close();
header("Location: index.php");
exit();
?>