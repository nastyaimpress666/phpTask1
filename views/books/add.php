<h2>Добавить книгу</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <div class="success"> Книга успешно добавлена!</div>
<?php endif; ?>


<form method="post" enctype="multipart/form-data" style = "padding:10px 10px">
    <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">

    <label>Название:</label>
    <input type="text" name="title" required>

    <label>Автор:</label>
    <input type="text" name="author" required>

    <label>Инвентарный номер:</label>
    <input type="number" name="inventory_number" required>

    <label>Место хранения:</label>
    <select name="storage_location" required>
        <option value="Стеллаж">Стеллаж</option>
        <option value="Зал">Зал</option>
    </select>

    <label>Электронная версия:</label>
    <select name="electronic_type">
        <option value="">Нет</option>
        <option value="url">Ссылка (URL)</option>
        <option value="file">Загрузить файл</option>
    </select>

    <div id="url_input" style="display: none;">
        <label>URL:</label>
        <input type="text" name="electronic_version" placeholder="https://...">
    </div>

    <div id="file_input" style="display: none;">
        <label>Файл:</label>
        <input type="file" name="electronic_file" accept=".pdf,.epub,.fb2">
    </div>

    <button type="submit" class = "btn" style = "padding: 11px 16px">Сохранить</button>
    <a href="/books" class = "btn">Отмена</a>
</form>

<script>
    document.querySelector('select[name="electronic_type"]').addEventListener('change', function() {
        const urlDiv = document.getElementById('url_input');
        const fileDiv = document.getElementById('file_input');

        if (this.value === 'url') {
            urlDiv.style.display = 'block';
            fileDiv.style.display = 'none';
        } else if (this.value === 'file') {
            urlDiv.style.display = 'none';
            fileDiv.style.display = 'block';
        } else {
            urlDiv.style.display = 'none';
            fileDiv.style.display = 'none';
        }
    });
</script>