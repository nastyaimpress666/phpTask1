<?php
namespace Controller;

use Model\BookCopy;
use Src\Auth\Auth;
use Src\Request;
use Src\View;

class SearchController
{
    public function qrLookup(Request $request): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        if ($request->method === 'POST') {
            $qrCode = $request->qr_code;

            $copy = BookCopy::where('qr_code', $qrCode)
                ->with(['activeReservation.user', 'activeReservation.reservedBy'])
                ->first();

            if (!$copy) {
                return (new View())->render('search.qr', ['error' => 'Экземпляр с таким QR-кодом не найден']);
            }

            return (new View())->render('search.result', ['copy' => $copy]);
        }

        return (new View())->render('search.qr');
    }
}