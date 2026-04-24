<?php
namespace App\Controllers;
use App\Models\UserModel;

class AuthController extends BaseController {
    public function loginForm() {
        if (session()->get('user_id')) return redirect()->to('/dashboard');
        return view('auth/login');
    }

    public function login() {
        if (!$this->validate(['email' => 'required|valid_email', 'password' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $user = (new UserModel())->where('email', $this->request->getPost('email'))->first();
        if ($user && password_verify($this->request->getPost('password'), $user['password_hash'])) {
            session()->set(['user_id' => $user['id'], 'user_email' => $user['email']]);
            return redirect()->to('/dashboard')->with('success', 'Zalogowano pomyślnie');
        }
        return redirect()->back()->withInput()->with('error', 'Błędne dane logowania');
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login');
    }
}