<?php


include_once 'header.php';

?>

   
<section class="flex-grow-1 d-flex justify-content-center pt-5">
    <div class="w-100" style="max-width: 480px;">
        <h2 class="text-center mb-4">Giriş Yap</h2>
        <form action="/includes/login.inc.php" method="post">
            <div class="row g-2 align-items-center mb-3">
                <div class="col-sm-5 text-end">
                    <label class="col-form-label">Kullanıcı adı veya Mail</label>
                </div>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="uid" placeholder="Kullanıcı adı veya Mail..">
                </div>
            </div>
            <div class="row g-2 align-items-center mb-3">
                <div class="col-sm-5 text-end">
                    <label class="col-form-label">Şifre</label>
                </div>
                <div class="col-sm-7">
                    <input type="password" class="form-control" name="pwd" placeholder="Şifre..">
                </div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Giriş Yap</button>
        </form>
        <?php
        if (isset($_GET["error"])) {
            if ($_GET["error"] == "emptyinput") {
                echo "<div class='alert alert-warning alert-dismissible fade show mt-3' role='alert'><strong>Uyarı!</strong> Boş alan bırakmayınız!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
            } else if ($_GET["error"] == "wronglogin") {
                echo "<div class='alert alert-danger alert-dismissible fade show mt-3' role='alert'><strong>Hata!</strong> Kullanıcı adı | mail veya şifre yanlış!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
            } else if ($_GET["error"] == "invaliduid") {
                echo "<div class='alert alert-danger alert-dismissible fade show mt-3' role='alert'><strong>Hata!</strong> Geçersiz kullanıcı adı | mail !<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
            } else if ($_GET["error"] == "stmtfailed") {
                echo "<div class='alert alert-danger alert-dismissible fade show mt-3' role='alert'><strong>Hata!</strong> İşlem başarısız!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
            }
        }
        ?>
    </div>
</section>

<?php

include_once 'footer.php';

?>