<?php
namespace Controller;

use Model\BookCopy;
use Model\Reservation;
use Model\User;
use Model\Role;
use Src\Auth\Auth;
use Src\Request;
use Src\View;
use Validation\Validator;

class ReservationController
{
    public function index(): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        if (!Auth::user()->isLibrarian()) {
            app()->route->redirect('/403');
        }

        $reservations = Reservation::with(['user', 'book', 'reservedBy'])
            ->where('status', 'Создана')
            ->where('expiry_date', '>', date('Y-m-d H:i:s'))
            ->orderBy('expiry_date')
            ->get();

        return (new View())->render('reservations.index', ['reservations' => $reservations]);
    }

    public function create(Request $request): string
    {
        if (!Auth::check() || !Auth::user()->isLibrarian()) {
            app()->route->redirect('/403');
        }

        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'book_id' => ['required'],
                'user_id' => ['required']
            ]);

            if ($validator->passes()) {
                $book = BookCopy::find($request->book_id);

                if ($book && $book->status === 'В зале') {
                    $expiryDate = date('Y-m-d H:i:s', strtotime('+2 hours'));

                    Reservation::create([
                        'user_id' => $request->user_id,
                        'book_id' => $request->book_id,
                        'expiry_date' => $expiryDate,
                        'reserved_by' => Auth::user()->user_id,
                        'status' => 'Создана'
                    ]);

                    $book->update(['status' => 'На брони']);
                    app()->route->redirect('/reservations');
                }
            }

            return (new View())->render('reservations.create', [
                'errors' => $validator->errors(),
                'books' => BookCopy::where('status', 'В зале')->get(),
                'readers' => $this->getReaders()
            ]);
        }

        $books = BookCopy::where('status', 'В зале')->get();
        $readers = $this->getReaders();

        return (new View())->render('reservations.create', [
            'books' => $books,
            'readers' => $readers
        ]);
    }
    public function myReservations(): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        $user = Auth::user();

        if (!$user->isReader()) {
            app()->route->redirect('/403');
        }

        $reservations = Reservation::with('book')
            ->where('user_id', $user->user_id)
            ->where('status', 'Создана')
            ->where('expiry_date', '>', date('Y-m-d H:i:s'))
            ->orderBy('expiry_date')
            ->get();

        $history = Reservation::with('book')
            ->where('user_id', $user->user_id)
            ->whereIn('status', ['завершена', 'отменена'])
            ->orderBy('reservation_date', 'desc')
            ->limit(10)
            ->get();

        return (new View())->render('reservations.my', [
            'reservations' => $reservations,
            'history' => $history
        ]);
    }

    public function cancel(int $id, Request $request): void
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return;
        }

        $reservation = Reservation::find($id);
        if (!$reservation) {
            app()->route->redirect('/reservations');
            return;
        }

        $user = Auth::user();

        if ($user->isReader() && $reservation->user_id !== $user->user_id) {
            app()->route->redirect('/403');
            return;
        }

        if (!$user->isLibrarian() && !$user->isReader()) {
            app()->route->redirect('/403');
            return;
        }

        $book = BookCopy::find($reservation->book_id);
        if ($book) {
            $book->update(['status' => 'В зале']);
        }

        $reservation->update(['status' => 'Завершена']);

        if ($user->isReader()) {
            app()->route->redirect('/my-reservations');
        } else {
            app()->route->redirect('/reservations');
        }
    }

    public function complete(int $id,Request $request): void
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return;
        }

        if (!Auth::user()->isLibrarian()) {
            app()->route->redirect('/403');
            return;
        }

        $reservation = Reservation::find($id);
        if (!$reservation) {
            app()->route->redirect('/reservations');
            return;
        }

        $book = BookCopy::find($reservation->book_id);
        if ($book) {
            $book->update(['status' => 'В зале']);
        }

        $reservation->update(['status' => 'Завершена']);
        app()->route->redirect('/reservations');
    }


    public function requestExtend(int $id): void
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return;
        }

        $reservation = Reservation::find($id);
        $user = Auth::user();

        if (!$reservation || $reservation->user_id !== $user->user_id) {
            app()->route->redirect('/403');
            return;
        }
        if ($reservation->status !== 'Создана') {
            app()->route->redirect('/my-reservations');
            return;
        }

        $newExpiry = date('Y-m-d H:i:s', strtotime($reservation->expiry_date . ' +1 hour'));
        $reservation->expiry_date = $newExpiry;
        $reservation->save();

        app()->route->redirect('/my-reservations?extended=1');
    }


    private function getReaders()
    {
        $readerRole = Role::where('role', 'reader')->first();
        if (!$readerRole) {
            return collect([]);
        }
        return User::where('role_id', $readerRole->role_id)->get();
    }
    public function issue(int $id,Request $request): void
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return;
        }

        if (!Auth::user()->isLibrarian()) {
            app()->route->redirect('/403');
            return;
        }

        $reservation = Reservation::find($id);
        if (!$reservation) {
            app()->route->redirect('/reservations');
            return;
        }

        $book = BookCopy::find($reservation->book_id);
        if ($book) {
            $book->update(['status' => 'Выдан']);  // Меняем статус на "Выдан"
        }

        $reservation->update(['status' => 'Завершена']);

        app()->route->redirect('/reservations?issued=1');
    }

    public function returnBook(int $id, Request $request): void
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
        if ($book) {
            $book->update(['status' => 'В зале']);
        }

        app()->route->redirect('/books?returned=1');
    }


    


}