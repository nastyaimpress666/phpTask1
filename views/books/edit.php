<h2>️ Редактирование книги</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?= $error ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="post" style = "padding: 10px 10px">
    <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">

    <label>Название:</label>
    <input type="text" name="title" value="<?= htmlspecialchars($book->title) ?>" required>

    <label>Автор:</label>
    <input type="text" name="author" value="<?= htmlspecialchars($book->author) ?>" required>

    <label>Инвентарный номер:</label>
    <input type="number" name="inventory_number" value="<?= $book->inventory_number ?>" required>

    <label>Место хранения:</label>
    <select name="storage_location" required>
        <option value="Стеллаж" <?= $book->storage_location == 'Стеллаж' ? 'selected' : '' ?>>Стеллаж</option>
        <option value="Зал" <?= $book->storage_location == 'Зал' ? 'selected' : '' ?>>Зал</option>
    </select>

    <label>Электронная версия:</label>
    <select name="electronic_version">
        <option value="">Нет</option>
        <option value="Ссылка" <?= $book->electronic_version == 'Ссылка' ? 'selected' : '' ?>>Ссылка</option>
        <option value="Файл" <?= $book->electronic_version == 'Файл' ? 'selected' : '' ?>>Файл</option>
    </select>

    <div class="actions" style="margin-top: 20px;">
        <button type="submit" class = "btn" style = "padding: 11px 16px"> Сохранить изменения</button>
        <a href="/books" class="btn"> Отмена</a>
    </div>
</form>