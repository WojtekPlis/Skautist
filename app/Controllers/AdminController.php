<?php
namespace App\Controllers;
use App\Models\UserModel;

class AdminController extends BaseController {
    public function users() {
        // Tylko admin tu wejdzie dzięki filtrowi w Routes.php
        $users = (new UserModel())->findAll();
        
        return view('admin/users', ['users' => $users]);
    }

    public function stats() {
        return '<h1>Statystyki Systemu (Admin Only)</h1><p>Tu będą wykresy i liczby...</p>';
    }
}