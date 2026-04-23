<?php
namespace Middlewares;

use Src\Auth\Auth;
use Src\Request;

class RoleMiddleware
{
    public function handle(Request $request, string $role = null)
    {
        if (!Auth::check()) {
            app()->route->redirect('/login');
            return null;
        }

        $user = Auth::user();

        $userRole = $user->getRoleName();

        if (empty($role)) {
            return $request;
        }

        $allowedRoles = explode('|', $role);

        if ($userRole === 'admin') {
            return $request;
        }

        if (!in_array($userRole, $allowedRoles)) {
            app()->route->redirect('/403');
            return null;
        }

        return $request;
    }
}