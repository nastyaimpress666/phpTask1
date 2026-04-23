<h1>Информация о книге</h1>

<table border="1" style="width: 100%; border-collapse: collapse;">
    <tr>
        <th style="width: 150px;">Поле</th>
        <th>Значение</th>
    </tr>
    <tr>
        <td>Название</td>
        <td><?= htmlspecialchars($copy->title) ?></td>
    </tr>
    <tr>
        <td>Автор</td>
        <td><?= htmlspecialchars($copy->author) ?></td>
    </tr>
    <tr>
        <td>Инвентарный номер</td>
        <td><?= $copy->inventory_number ?></td>
    </tr>
    <tr>
        <td>Место хранения</td>
        <td><?= $copy->storage_location ?></td>
    </tr>
    <tr>
        <td>Статус</td>
        <td>
            <?php if ($copy->status === 'В зале'): ?>
                <span class="status-badge status-available"> В зале</span>
            <?php elseif ($copy->status === 'На брони'): ?>
                <span class="status-badge status-reserved"> На брони</span>
                <?php if ($copy->activeReservation): ?>
                    <small>до <?= date('d.m.Y H:i', strtotime($copy->activeReservation->expiry_date)) ?></small>
                <?php endif; ?>
            <?php elseif ($copy->status === 'Выдан'): ?>
                <span class="status-badge status-loaned"> Выдан</span>
            <?php else: ?>
                <?= $copy->status ?>
            <?php endif; ?>
        </td>
    </tr>
    <?php if ($copy->electronic_version): ?>
        <tr>
            <th>Электронная версия</th>
            <td>
                <a href="/book/read/<?= $copy->book_id ?>" target="_self" class="btn"> Читать онлайн</a>
            </td>
        </tr>
    <?php endif; ?>
    <tr>
        <td>QR-код</td>
        <td><code><?= $copy->qr_code ?></code></
    </tr>
</table>

<?php if ($copy->activeReservation): ?>
    <h3> Информация о бронировании</h3>
    <table border="1" style="width: 100%; border-collapse: collapse;">
        <tr>
            <th style="width: 150px;">Читатель</th>
            <td><?= htmlspecialchars($copy->activeReservation->user->name ?? '-') ?></
        </tr>
        <tr>
            <th>Бронировано до</th>
            <td><?= date('d.m.Y H:i', strtotime($copy->activeReservation->expiry_date)) ?></
        </tr>
        <tr>
            <th>Библиотекарь</th>
            <td><?= htmlspecialchars($copy->activeReservation->reservedBy->name ?? '-') ?></
        </tr>
    </table>
<?php endif; ?>

<div class="actions" style="margin-top: 20px; display: flex; gap: 10px;">
    <a href="/search/qr" class="btn"> Новый поиск</a>
    <a href="/books" class="btn"> К списку книг</a>

    <?php if (app()->auth->user()->isLibrarian() && $copy->status === 'В зале'): ?>
        <a href="/reservations/create?book_id=<?= $copy->book_id ?>" class="btn"> Забронировать</a>
    <?php endif; ?>
</div>