<?php
namespace Controller;

use Model\BookCopy;
use Src\Auth\Auth;
use Src\Request;
use Src\View;
use Validation\Validator;

class BookController
{
    public function index(): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        $books = BookCopy::all();
        return (new View())->render('books.index', ['books' => $books]);
    }

    public function add(Request $request): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        if (!Auth::user()->isLibrarian()) {
            app()->route->redirect('/403');
        }

        if ($request->method === 'POST') {
            $title = $request->get('title');
            $author = $request->get('author');
            $inventory_number = $request->get('inventory_number');
            $storage_location = $request->get('storage_location');

            $errors = [];

            // Валидация обязательных полей
            if (empty($title)) {
                $errors[] = 'Название обязательно';
            }
            if (empty($author)) {
                $errors[] = 'Автор обязателен';
            }
            if (empty($inventory_number)) {
                $errors[] = 'Инвентарный номер обязателен';
            }

            // Проверка уникальности инвентарного номера
            if (!empty($inventory_number)) {
                $existingBook = BookCopy::where('inventory_number', $inventory_number)->first();
                if ($existingBook) {
                    $errors[] = 'Книга с таким инвентарным номером уже существует!';
                }
            }

            if (!empty($errors)) {
                return (new View())->render('books.add', ['errors' => $errors]);
            }

            $data = [
                'title' => $title,
                'author' => $author,
                'inventory_number' => $inventory_number,
                'storage_location' => $storage_location,
                'status' => 'В зале',
                'qr_code' => 'BOOK_' . $inventory_number
            ];

            try {
                BookCopy::create($data);
                app()->route->redirect('/books?success=1');
            } catch (\Exception $e) {
                // Если ошибка дублирования
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    $errors[] = 'Книга с таким инвентарным номером уже существует!';
                } else {
                    $errors[] = 'Ошибка сохранения: ' . $e->getMessage();
                }
                return (new View())->render('books.add', ['errors' => $errors]);
            }
        }

        return (new View())->render('books.add');
    }
    public function returnBook(int $id,Request $request): void
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return;
        }

        if (!Auth::user()->isLibrarian()) {
            app()->route->redirect('/403');
            return;
        }

        $book = BookCopy::find($id);

        if (!$book) {
            app()->route->redirect('/books');
            return;
        }

        // Меняем статус с "Выдан" на "В зале"
        if ($book->status === 'Выдан') {
            $book->update(['status' => 'В зале']);
        }

        app()->route->redirect('/books?returned=1');
    }
    public function delete(int $id,Request $request): void
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return;
        }

        if (!Auth::user()->isAdmin()) {
            app()->route->redirect('/403');
            return;
        }

        $book = BookCopy::find($id);

        if ($book) {
            $book->delete();
        }

        app()->route->redirect('/books?deleted=1');
    }
    // Редактирование книги
    public function edit(int $id,Request $request): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        if (!Auth::user()->isLibrarian()) {
            app()->route->redirect('/403');
        }

        $book = BookCopy::find($id);

        if (!$book) {
            app()->route->redirect('/books');
        }

        if ($request->method === 'POST') {
            $errors = [];

            if (empty($request->title)) $errors[] = 'Название обязательно';
            if (empty($request->author)) $errors[] = 'Автор обязателен';
            if (empty($request->inventory_number)) $errors[] = 'Инвентарный номер обязателен';

            // Проверка уникальности инвентарного номера (исключая текущую книгу)
            if (!empty($request->inventory_number) && $request->inventory_number != $book->inventory_number) {
                $existingBook = BookCopy::where('inventory_number', $request->inventory_number)->first();
                if ($existingBook) {
                    $errors[] = 'Книга с таким инвентарным номером уже существует!';
                }
            }

            if (empty($errors)) {
                $data = [
                    'title' => $request->title,
                    'author' => $request->author,
                    'inventory_number' => $request->inventory_number,
                    'storage_location' => $request->storage_location,
                    'qr_code' => 'BOOK_' . $request->inventory_number
                ];

                $book->update($data);
                app()->route->redirect('/books?edited=1');
            }

            return (new View())->render('books.edit', [
                'book' => $book,
                'errors' => $errors
            ]);
        }

        return (new View())->render('books.edit', ['book' => $book]);
    }
    public function readElectronic(int $id): void
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return;
        }

        $book = BookCopy::find($id);

        if (!$book) {
            app()->route->redirect('/books');
            return;
        }

        if (!empty($book->electronic_version) && filter_var($book->electronic_version, FILTER_VALIDATE_URL)) {
            header('Location: ' . $book->electronic_version);
            exit();
        }

        app()->route->redirect('/books?error=no_electronic');
    }
}