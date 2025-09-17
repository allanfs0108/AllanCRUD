<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
</head>
<body style="background-color: rgba(136, 200, 243, 1);">
<div class="container">
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show">
            <?= $_SESSION['message'] ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card card-body mt-5">
                <h3 class="text-center">Login</h3>
                <form action="authenticate.php" method="POST">
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="Senha" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-block" style="background-color: rgba(110, 183, 231, 1); border: rgba(231, 110, 110, 1);">Login</button>
                </form>
                <div class="text-center mt-3">
                    <a href="register.php" class="text-secondary">Cadastre-se</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
