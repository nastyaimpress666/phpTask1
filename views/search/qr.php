<h1>Поиск книги по QR-коду</h1>
<?php if (!empty($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="post" style = "padding: 10px 10px">
    <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
    <label>QR-код: <input type="text" name="qr_code" placeholder="Введите или отсканируйте QR-код" autofocus></label>
    <button type="submit" class = "btn">Найти</button>
</form>