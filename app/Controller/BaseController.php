<?php
namespace Controller;

use Src\Auth\Auth;

class BaseController
{
    protected function checkRole($allowedRoles)
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return false;
        }

        $user = Auth::user();

        if (!in_array($user->role, $allowedRoles)) {
            app()->route->redirect('/403');
            return false;
        }

        return true;
    }

    protected function isAdmin()
    {
        return Auth::check() && Auth::user()->isAdmin();
    }

    protected function isLibrarian()
    {
        return Auth::check() && Auth::user()->isLibrarian();
    }

    protected function isReader()
    {
        return Auth::check() && Auth::user()->isReader();
    }
}