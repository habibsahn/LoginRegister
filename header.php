<?php
session_start();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoginRegister</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="d-flex flex-column min-vh-100">
    
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                  <a class="nav-link active" aria-current="page" href="index.php">Anasayfa</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="contact.php">İletişim</a>
                </li>
                <?php
                if (isset($_SESSION["useruid"])) {
                    echo '<li class="nav-item"><a class="nav-link" href="profile.php">Profil</a></li>';
                    echo '<li class="nav-item"><a class="nav-link" href="/includes/logout.inc.php">Çıkış Yap</a></li>';
                }
                else {
                   echo '<li class="nav-item"><a class="nav-link" href="signup.php">Kayıt Ol</a></li>';
                   echo '<li class="nav-item"><a class="nav-link" href="login.php">Giriş Yap</a></li>';
                }
                ?>
              </ul>
            </div>
        </div>
    </nav>