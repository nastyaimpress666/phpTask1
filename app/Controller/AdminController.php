<?php
namespace Controller;

use Model\User;
use Model\Role;
use Src\Request;
use Src\View;
use Validation\Validator;

class AdminController
{
    public function users(): string
    {
        $users = User::all();
        return (new View())->render('admin.users', ['users' => $users]);
    }

    public function addUser(Request $request): string
    {
        $roles = [
            1 => 'admin',
            2 => 'librarian',
            3 => 'reader'
        ];

        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'name' => ['required'],
                'surname' => ['required'],
                'login' => ['required', 'unique:Users,login'],
                'password' => ['required'],
                'role_id' => ['required']
            ], [
                'required' => 'Поле :field обязательно',
                'unique' => 'Поле :field должно быть уникальным'
            ]);

            if ($validator->passes()) {
                $userData = $request->all();
                $userData['password'] = md5($userData['password']);
                unset($userData['csrf_token']);

                User::create($userData);
                app()->route->redirect('/admin/users');
            }

            return (new View())->render('admin.add_user', [
                'errors' => $validator->errors(),
                'roles' => $roles
            ]);
        }

        return (new View())->render('admin.add_user', ['roles' => $roles]);
    }

    public function deleteUser(Request $request, int $id): void
    {
        $user = User::find($id);
        if ($user && $user->role_id != 1) {
            $user->delete();
        }
        app()->route->redirect('/admin/users');
    }
}