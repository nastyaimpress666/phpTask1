<h1>Активные бронирования</h1>

<a href="/reservations/create" class="btn"> Создать бронь</a>

<?php if (isset($reservations) && $reservations->count() > 0): ?>
    <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
        <tr style="background: #333; color: white;">
            <th>Книга</th>
            <th>Читатель</th>
            <th>Бронировано до</th>
            <th>Библиотекарь</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($reservations as $res): ?>
            <tr>
                <td><?= $res->book->title ?> (Инв. №<?= $res->book->inventory_number ?>)</td>
                <td><?= $res->user->name ?> (<?= $res->user->login ?>)</td>
                <td><?= date('d.m.Y H:i', strtotime($res->expiry_date)) ?></td>
                <td><?= $res->reservedBy->name ?? '-' ?></td>
                <td>
                    <form method="POST" action="/reservations/issue/<?= $res->reservation_id ?>" style="display:inline">
                        <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
                        <button type="submit" class="btn" style="padding: 11px 16px"> Выдать книгу</button>
                    </form>
                    <form method="POST" action="/reservations/complete/<?= $res->reservation_id ?>" style="display:inline">
                        <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
                        <button type="submit" class = "btn" style="padding: 11px 16px"> Завершить</button>
                    </form>
                    <form method="POST" action="/reservations/cancel/<?= $res->reservation_id ?>" style="display:inline">
                        <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
                        <button type="submit" class = "btn" style="padding: 11px 16px"> Отменить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Нет активных бронирований.</p>
<?php endif; ?>