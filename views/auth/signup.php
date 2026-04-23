<h2>Регистрация</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <?php foreach ($errors as $field => $error): ?>
            <?= implode(', ', $error) ?><br>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" style = "padding: 10px 10px">
    <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">

    <label>Имя: <input type="text" name="name" required></label><br>
    <label>Фамилия: <input type="text" name="surname" required></label><br>
    <label>Логин: <input type="text" name="login" required></label><br>
    <label>Пароль: <input type="password" name="password" required></label><br>

    <button type="submit" class = "btn">Зарегистрироваться</button>
</form>

<a href="/login" class = "btn">Уже есть аккаунт? Войдите</a>