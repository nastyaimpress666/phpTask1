<h1>Управление книгами</h1>

<?php if (isset($_GET['edited'])): ?>
    <div class="success"> Книга успешно отредактирована!</div>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <div class="success"> Книга успешно удалена!</div>
<?php endif; ?>

<?php if (app()->auth->user()->isLibrarian()): ?>
    <div class="mb-4">
        <a href="/books/add" class="btn"> Добавить книгу</a>
    </div>
<?php endif; ?>

<?php if (isset($books) && $books->count() > 0): ?>
    <div class="card">
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
            <tr style="background: #8b6b47; color: white;">
                <th>ID</th>
                <th>Название</th>
                <th>Автор</th>
                <th>Инв. номер</th>
                <th>Место</th>
                <th>Статус</th>
                <th>QR-код</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= $book->book_id ?></td>
                    <td><?= htmlspecialchars($book->title) ?></td>
                    <td><?= htmlspecialchars($book->author) ?></td>
                    <td><?= $book->inventory_number ?></td>
                    <td><?= $book->storage_location ?></td>
                    <td>
                        <?php if ($book->status === 'В зале'): ?>
                            <span class="status-badge status-available"> В зале</span>
                        <?php elseif ($book->status === 'На брони'): ?>
                            <span class="status-badge status-reserved"> На брони</span>
                        <?php else: ?>
                            <span class="status-badge status-loaned"> Выдан</span>
                            <?php if (app()->auth->user()->isLibrarian()): ?>
                                <form method="POST" action="/books/return/<?= $book->book_id ?>" style="display:inline">
                                    <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
                                    <button type="submit" class="btn"> Вернуть</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td><?= $book->qr_code ?? '-' ?></td>
                    <td class="actions">
                        <?php if (app()->auth->user()->isLibrarian()): ?>
                            <a href="/books/edit/<?= $book->book_id ?>" class="btn"> Редактировать</a>
                        <?php endif; ?>
                        <?php if ($book->electronic_version): ?>
                            <a href="/book/read/<?= $book->book_id ?>" target="_self" class="btn"> Читать</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                        <?php if (app()->auth->user()->isAdmin()): ?>
                            <form method="POST" action="/books/delete/<?= $book->book_id ?>" style="display:inline">
                                <input type="hidden" name="csrf_token" value="<?= app()->auth->generateCSRF() ?>">
                                <button type="submit" style="padding: 12px 16px" class="btn" onclick="return confirm('Удалить книгу? Это действие нельзя отменить!')"> Удалить</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="card text-center">
        <p> Нет книг в библиотеке.</p>
        <?php if (app()->auth->user()->isLibrarian()): ?>
            <a href="/books/add" class="btn"> Добавить первую книгу</a>
        <?php endif; ?>
    </div>
<?php endif; ?>