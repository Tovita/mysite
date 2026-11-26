<?php

session_start();

if (isset($_SESSION['user'])) {
  header("Location: /");
}



?>
<!DOCTYPE html>
<html>
  <head>
  <meta charset="UTF-8">
  <title>Регистрация</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:Arial,sans-serif;background:#0B0B0B;color:#F5F2ED;min-height:100vh;
        display:flex;align-items:center;justify-content:center;padding:20px}
    .box{background:#161616;border:1px solid #262626;border-radius:12px;padding:32px;
        width:100%;max-width:420px}
    h1{font-size:1.6rem;margin-bottom:24px;text-align:center}
    .field{margin-bottom:16px}
    label{display:block;font-size:.8rem;color:#aaa;margin-bottom:6px}
    input{width:100%;padding:11px;background:#111;border:1px solid #262626;
          border-radius:8px;color:#F5F2ED;outline:0}
    input:focus{border-color:#8B0D1A}
    .invalid input{border-color:#e74c3c}
    .err{display:block;color:#ff6b6b;font-size:.78rem;margin-top:5px}
    .fail{background:rgba(231,76,60,.12);border:1px solid #e74c3c;color:#ff6b6b;
          padding:12px;border-radius:8px;margin-bottom:16px;text-align:center;font-size:.85rem}
    .ok{background:rgba(46,204,113,.12);border:1px solid #2ecc71;color:#2ecc71;
        padding:12px;border-radius:8px;margin-bottom:16px;text-align:center;font-size:.85rem}
    button{width:100%;padding:13px;background:#8B0D1A;color:#fff;border:0;border-radius:8px;
          font-weight:600;text-transform:uppercase;cursor:pointer}
    .foot{text-align:center;font-size:.8rem;color:#888;margin-top:16px}
    .foot a{color:#c94b57;text-decoration:none}
  </style>
  </head>
  <body>
  <div class="box">
    <h1>Регистрация</h1>
    
    <? if (isset($_SESSION['fail'])): ?>
      <div class="fail"><?= $_SESSION['fail'] ?></div>
      <? unset($_SESSION['fail']) ?>
    <? endif ?>

    <? if (isset($_SESSION['ok'])): ?>
      <div class="ok"><?= $_SESSION['ok'] ?></div>
      <? unset($_SESSION['ok']) ?>
    <? endif ?>

    <form method="post" action="action/registration.php" novalidate>
      <div class="field">
        <label>Имя</label>
        <input type="text" name="name" value="">
      </div>
      <div class="field">
        <label>E-mail</label>
        <input type="text" name="email" value="">
      </div>
      <div class="field ">
        <label>Пароль</label>
        <input type="password" name="password">
      </div>
      <div class="field">
        <label>Повторите пароль</label>
        <input type="password" name="password2">
      </div>
      <button type="submit">Регистрация</button>
    </form>
    <p class="foot">Есть аккаунт? <a href="authorization.php">Войти</a></p>
  </div>
</body>
</html>