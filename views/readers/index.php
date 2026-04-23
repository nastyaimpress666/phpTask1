<h1>Список читателей</h1>

<?php if (isset($readers) && $readers->count() > 0): ?>
    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
        <tr style="background: #333; color: white;">
            <th>ID</th>
            <th>Имя</th>
            <th>Логин</th>
            <th>Дата регистрации</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($readers as $reader): ?>
            <tr>
                <td><?= $reader->user_id ?></td>
                <td><?= htmlspecialchars($reader->name) ?></td>
                <td><?= $reader->login ?></td>
                <td><?= $reader->created_at ?? '—' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Нет зарегистрированных читателей.</p>
<?php endif; ?>