<?php
use Src\Route;

// ========== Auth ==========
Route::add(['GET', 'POST'], '/login', [Controller\AuthController::class, 'login']);
Route::add(['GET', 'POST'], '/signup', [Controller\AuthController::class, 'signup']);
Route::add(['GET'], '/logout', [Controller\AuthController::class, 'logout']);

// ========== Главная страница ==========
Route::add(['GET'], '/', [Controller\Site::class, 'index']);

// ========== Readers  ==========
Route::add(['GET'], '/profile', [Controller\ReaderController::class, 'profile'])
    ->middleware('auth');

Route::add(['GET'], '/my-reservations', [Controller\ReservationController::class, 'myReservations'])
    ->middleware('auth');

Route::add(['POST'], '/reservations/cancel/{id}', [Controller\ReservationController::class, 'cancel'])
    ->middleware('auth');

Route::add(['POST'], '/reservations/extend/{id}', [Controller\ReservationController::class, 'requestExtend'])
    ->middleware('auth');

Route::add(['GET'], '/book/read/{id}', [Controller\BookController::class, 'readElectronic'])
    ->middleware('auth');

// ========== Librarians & Admins ==========
Route::add(['GET'], '/books', [Controller\BookController::class, 'index'])
    ->middleware('auth');

Route::add(['GET', 'POST'], '/books/add', [Controller\BookController::class, 'add'])
    ->middleware('auth');

Route::add(['GET', 'POST'], '/books/edit/{id}', [Controller\BookController::class, 'edit'])
    ->middleware('auth');

// Выдача книги по брони
Route::add(['POST'], '/reservations/issue/{id}', [Controller\ReservationController::class, 'issue'])
    ->middleware('auth');

// Возврат книги
Route::add(['POST'], '/books/return/{id}', [Controller\BookController::class, 'returnBook'])
    ->middleware('auth');

Route::add(['POST'], '/books/delete/{id}', [Controller\BookController::class, 'delete'])
    ->middleware('auth');

Route::add(['GET'], '/readers', [Controller\ReaderController::class, 'index'])
    ->middleware('auth');

Route::add(['GET', 'POST'], '/reservations/create', [Controller\ReservationController::class, 'create'])
    ->middleware('auth');

Route::add(['GET'], '/reservations', [Controller\ReservationController::class, 'index'])
    ->middleware('auth');

Route::add(['POST'], '/reservations/complete/{id}', [Controller\ReservationController::class, 'complete'])
    ->middleware('auth');

Route::add(['GET', 'POST'], '/search/qr', [Controller\SearchController::class, 'qrLookup'])
    ->middleware('auth');

// ========== Admins only ==========
Route::add(['GET'], '/admin/users', [Controller\AdminController::class, 'users'])
    ->middleware('auth');

Route::add(['GET', 'POST'], '/admin/users/add', [Controller\AdminController::class, 'addUser'])
    ->middleware('auth');

Route::add(['POST'], '/admin/users/delete/{id}', [Controller\AdminController::class, 'deleteUser'])
    ->middleware('auth');

// ========== 403 ==========
Route::add(['GET'], '/403', [Controller\Site::class, 'forbidden']);