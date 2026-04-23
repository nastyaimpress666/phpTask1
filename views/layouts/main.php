<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Библиотека - Читальный зал</title>
    <link rel="stylesheet" href="/public/css/main.css">
</head>
<body>
<header>
    <nav>
        <a href="/" class="logo"> Библиотека</a>
        <div class="nav-links">
            <?php if (app()->auth->check()): ?>
                <?php $user = app()->auth->user(); ?>
                <?php if ($user->isReader()): ?>
                    <a href="/profile"> Мой профиль</a>
                    <a href="/my-reservations"> Мои бронирования</a>
                    <a href="/books"> Книги</a>
                    <a href="/search/qr">Поиск по QR</a>
                <?php else: ?>
                    <a href="/books"> Книги</a>
                    <a href="/readers"> Читатели</a>
                    <a href="/reservations"> Бронирования</a>
                    <a href="/search/qr"> Поиск по QR</a>
                <?php endif; ?>
                <?php if ($user->isAdmin()): ?>
                    <a href="/admin/users"> Пользователи</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="/login"> Вход</a>
                <a href="/signup"> Регистрация</a>
            <?php endif; ?>
        </div>
        <div class="user-info">
            <?php if (app()->auth->check()): ?>
                <span class="user-name"> <?= htmlspecialchars(app()->auth->user()->name) ?></span>
                <a href="/logout" class="btn btn-danger"> Выйти</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main>
    <?= $content ?? '' ?>
</main>
</body>
</html>