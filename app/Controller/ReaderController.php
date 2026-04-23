<?php
namespace Controller;

use Src\Auth\Auth;
use Src\View;

class ReaderController
{
    public function index(): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        $user = Auth::user();

        if (!$user->isLibrarian()) {
            app()->route->redirect('/403');
        }

        $readers = \Model\User::where('role_id', 3)->get();

        return (new View())->render('readers.index', ['readers' => $readers]);
    }

    public function profile(): string
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        $user = Auth::user();

        if (!$user->isReader()) {
            app()->route->redirect('/403');
        }

        return (new View())->render('readers.profile', ['user' => $user]);
    }
}