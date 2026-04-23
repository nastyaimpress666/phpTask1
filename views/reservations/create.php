<h2>Создание бронирования</h2>

<?php if (!empty($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<?php if ($books->count() == 0): ?>
    <div class="error">Нет доступных книг для бронирования. Все книги либо выданы, либо уже на брони.</div>
<?php endif; ?>

<form method="post" style = "padding: 10px 10px">
    <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">

    <label>Книга:
        <select name="book_id" required>
            <option value="">-- Выберите книгу --</option>
            <?php foreach ($books as $book): ?>
                <option value="<?= $book->book_id ?>">
                    <?= $book->title ?> (<?= $book->author ?>) - Инв. №<?= $book->inventory_number ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <br><br>

    <label>Читатель:
        <select name="user_id" required>
            <option value="">-- Выберите читателя --</option>
            <?php foreach ($readers as $reader): ?>
                <option value="<?= $reader->user_id ?>"><?= $reader->name ?> (<?= $reader->login ?>)</option>
            <?php endforeach; ?>
        </select>
    </label>
    <br><br>

    <button type="submit" class = "btn" style = "padding: 11px 16px">Забронировать (на 2 часа)</button>
    <a href="/reservations" class = "btn">Отмена</a>
</form>