<?php
namespace App\Controllers;
use App\Models\UserModel;

class ProfileController extends BaseController {
    public function index() {
        $user = (new UserModel())->find(session()->get('user_id'));
        return view('profile/index', ['user' => $user]);
    }

    public function regenerateToken() {
        $newToken = bin2hex(random_bytes(32));
        (new UserModel())->update(session()->get('user_id'), ['api_token' => $newToken]);
        session()->setFlashdata('success', 'Nowy token wygenerowany! Skopiuj go: ' . $newToken);
        return redirect()->back();
    }
}