<h1>Мой профиль</h1>

<table border="1" style="width: 100%; max-width: 500px;">
    <tr>
        <th>ID</th>
        <td><?= $user->user_id ?></td>
    </tr>
    <tr>
        <th>Имя</th>
        <td><?= htmlspecialchars($user->name) ?></td>
    </tr>
    <tr>
        <th>Логин</th>
        <td><?= $user->login ?></td>
    </tr>
    <tr>
        <th>Роль</th>
        <td><?= $user->getRoleName() ?></td>
    </tr>
    <tr>
        <th>Дата регистрации</th>
        <td><?= $user->created_at ?? '—' ?></td>
    </tr>
</table>

<a href="/books" class="btn">К списку книг</a>