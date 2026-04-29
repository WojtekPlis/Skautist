<?php
namespace App\Controllers\Api;
use App\Controllers\BaseController;

class TestController extends BaseController {
    public function hello() {
        return $this->response->setJSON([
            'message' => 'API działa! 🎉',
            'timestamp' => date('c')
        ]);
    }
}