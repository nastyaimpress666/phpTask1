<h1>Управление пользователями</h1>
<a href="/admin/users/add" class="btn"> Добавить пользователя</a>

<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
    <tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Фамилия</th>
        <th>Логин</th>
        <th>Роль</th>
        <th>Действия</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user->user_id ?></td>
            <td><?= htmlspecialchars($user->name) ?></td>
            <td><?= htmlspecialchars($user->surname ?? '') ?></td>
            <td><?= $user->login ?></td>
            <td>
                <?php
                if ($user->role_id == 1):
                    echo ' Администратор';
                elseif ($user->role_id == 2):
                    echo ' Библиотекарь';
                elseif ($user->role_id == 3):
                    echo ' Читатель';
                else:
                    echo '-';
                endif;
                ?>
            </td>
            <td>
                <?php if ($user->role_id != 1):  ?>
                    <form method="POST" action="/admin/users/delete/<?= $user->user_id ?>" style="display:inline">
                        <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
                        <button type="submit" class="btn" onclick="return confirm('Удалить пользователя?')"> Удалить</button>
                    </form>
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>