

<div class="register-container">
    <h2 class="register-title">Регистрация нового пользователя</h2>

    <h3 class="register-message"><?= $message ?? ''; ?></h3>

    <form method="post">
        <label>
            Имя
            <input type="text" name="name">
        </label>
        <label>
            Логин
            <input type="text" name="login">
        </label>
        <label>
            Пароль
            <input type="password" name="password">
        </label>
        <button>Зарегистрироваться</button>
    </form>
</div>
