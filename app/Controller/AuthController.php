<?php
namespace Controller;

use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\View;
use Validation\Validator;
use Model\Role;

class AuthController
{
    public function signup(Request $request): string
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'name' => ['required'],
                'surname' => ['required'],
                'login' => ['required', 'unique:Users,login'],
                'password' => ['required']
            ], [
                'required' => 'Поле :field обязательно',
                'unique' => 'Поле :field должно быть уникальным'
            ]);

            if ($validator->passes()) {
                $readerRole = Role::where('role', 'reader')->first();
                $userData = $request->all();
                $userData['role_id'] = $readerRole->role_id;
                unset($userData['csrf_token']);

                User::create($userData);
                app()->route->redirect('/login?registered=1');
            }

            return (new View())->render('auth.signup', [
                'errors' => $validator->errors()
            ]);
        }

        return (new View())->render('auth.signup');
    }

    public function login(Request $request): string
    {
        if ($request->method === 'POST') {
            $user = User::where('login', $request->login)->first();

            if ($user && $user->password === md5($request->password)) {
                Auth::login($user);

                if ($user->isReader()) {
                    app()->route->redirect('/profile');
                } else {
                    app()->route->redirect('/books');
                }
                return '';
            }

            return (new View())->render('auth.login', [
                'error' => 'Неправильный логин или пароль'
            ]);
        }

        return (new View())->render('auth.login');
    }

    public function logout(): void
    {
        Auth::logout();
        app()->route->redirect('/login');
    }
}