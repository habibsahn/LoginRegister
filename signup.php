<?php


include_once 'header.php';

?>

   
<section class="flex-grow-1 d-flex justify-content-center pt-5">
    <div class="w-100" style="max-width: 480px;">
        <h2 class="text-center mb-4">Kayıt Ol</h2>
        <form action="/includes/signup.inc.php" method="post">
            <div class="row g-2 align-items-center mb-3">
                <div class="col-sm-4 text-end">
                    <label class="col-form-label">İsim</label>
                </div>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="name" placeholder="Tam İsim..">
                </div>
            </div>
            <div class="row g-2 align-items-center mb-3">
                <div class="col-sm-4 text-end">
                    <label class="col-form-label">Mail</label>
                </div>
                <div class="col-sm-8">
                    <input type="email" class="form-control" name="email" placeholder="Mail..">
                </div>
            </div>
            <div class="row g-2 align-items-center mb-3">
                <div class="col-sm-4 text-end">
                    <label class="col-form-label">Kullanıcı Adı</label>
                </div>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="uid" placeholder="Kullanıcı Adı..">
                </div>
            </div>
            <div class="row g-2 align-items-center mb-3">
                <div class="col-sm-4 text-end">
                    <label class="col-form-label">Şifre</label>
                </div>
                <div class="col-sm-8">
                    <input type="password" class="form-control" name="pwd" placeholder="Şifre..">
                </div>
            </div>
            <div class="row g-2 align-items-center mb-3">
                <div class="col-sm-4 text-end">
                    <label class="col-form-label">Şifre Tekrar</label>
                </div>
                <div class="col-sm-8">
                    <input type="password" class="form-control" name="pwdrepeat" placeholder="Şifre Tekrar..">
                </div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Kayıt Ol</button>
        </form>
    </div>
</section>

<?php

include_once 'footer.php';

?>