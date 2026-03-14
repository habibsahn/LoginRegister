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
                    <input type="text" class="form-control" name="name" placeholder="Kullanıcı adı veya Mail..">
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
    </div>
</section>

<?php

include_once 'footer.php';

?>