<h1> Мои бронирования</h1>

<?php if (!empty($_GET['extended'])): ?>
    <div class="success"> Бронирование продлено на 1 час!</div>
<?php endif; ?>

<?php if (!empty($reservations) && $reservations->count() > 0): ?>
    <div class="card">
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
            <tr style="background: #8b6b47; color: white;">
                <th>Книга</th>
                <th>Автор</th>
                <th>Бронировано до</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($reservations as $res): ?>
                <?php
                $now = new DateTime();
                $expiry = new DateTime($res->expiry_date);
                $hoursLeft = $now->diff($expiry)->h + ($now->diff($expiry)->days * 24);
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($res->book->title) ?></strong></td>
                    <td><?= htmlspecialchars($res->book->author) ?></td>
                    <td>
                        <?= date('d.m.Y H:i', strtotime($res->expiry_date)) ?>
                        <?php if ($hoursLeft <= 1 && $hoursLeft > 0): ?>
                            <span style="background: #fef5e7; color: #f39c12; padding: 2px 8px; border-radius: 12px; font-size: 11px;"> Скоро закончится</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <form method="POST" action="/reservations/extend/<?= $res->reservation_id ?>" style="display:inline">
                            <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
                            <button type="submit" class="btn"> Продлить на час</button>
                        </form>
                        <form method="POST" action="/reservations/cancel/<?= $res->reservation_id ?>" style="display:inline">
                            <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
                            <button type="submit" class="btn" onclick="return confirm('Отменить бронирование?')"> Отменить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="card text-center">
        <p> У вас нет активных бронирований</p>
        <a href="/books" class="btn"> Посмотреть книги</a>
    </div>
<?php endif; ?>

<hr style="margin: 30px 0;">

<h3> История бронирований</h3>
<?php if (!empty($history) && $history->count() > 0): ?>
    <div class="card">
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
            <tr style="background: #ccc;">
                <th>Книга</th>
                <th>Дата брони</th>
                <th>Статус</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($history as $res): ?>
                <tr>
                    <td><?= htmlspecialchars($res->book->title) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($res->reservation_date)) ?></td>
                    <td>
                        <?php if ($res->status === 'Завершена'): ?>
                             Завершено
                        <?php else: ?>
                             Отменено
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p>Нет истории бронирований</p>
<?php endif; ?>
