<link href="/public/css/login.css" rel="stylesheet">

<div class="auth-container">
    <h2 class="auth-title">Авторизация</h2>

    <h3 class="auth-message"><?= $message ?? ''; ?></h3>

    <?php if (app()->auth::check()): ?>
        <h3 class="user-greeting"><?= app()->auth->user()->name ?? ''; ?></h3>
    <?php else: ?>
        <form method="post">
            <label>
                Логин
                <input type="text" name="login">
            </label>
            <label>
                Пароль
                <input type="password" name="password">
            </label>
            <button>Войти</button>
        </form>
    <?php endif; ?>
</div>
