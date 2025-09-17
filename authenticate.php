<?php
session_start();
require_once 'conn.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método inválido");

    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if (!$email || !$password) throw new Exception("Email e senha são obrigatórios");

    $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['message'] = "Bem-vindo " . $user['email'];
            $_SESSION['message_type'] = "primary";
            header("Location: index.php");
            exit();
        }
    }
    $_SESSION['message'] = "Email ou senha inválidos";
    $_SESSION['message_type'] = "danger";
    header("Location: login.php");
} catch(Exception $e){
    $_SESSION['message'] = $e->getMessage();
    $_SESSION['message_type'] = "danger";
    header("Location: login.php");
} finally {
    $conn->close();
}
?>