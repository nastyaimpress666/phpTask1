<?php
namespace Controller;

use Src\Auth\Auth;
use Src\View;

class Site
{
    public function index(): void
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isReader()) {
                app()->route->redirect('/profile');
            } else {
                app()->route->redirect('/books');
            }
        } else {
            app()->route->redirect('/login');
        }
    }

    public function forbidden(): string
    {
        return (new View())->render('site.forbidden');
    }
}