<h2>Авторизация</h2>
<?php if (!empty($message)): ?>
    <div class="error"><?= $message ?></div>
<?php endif; ?>

<form method="post" style = "padding: 10px 10px">
    <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
    <label>Логин: <input type="text" name="login" required></label>
    <label>Пароль: <input type="password" name="password" required></label>
    <button type="submit" class = "btn">Войти</button>
</form>
<a href="/signup" class = "btn">Нет аккаунта? Зарегистрируйтесь</a>