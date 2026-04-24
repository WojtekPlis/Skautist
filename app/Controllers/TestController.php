<?php
namespace App\Controllers;

class TestController extends BaseController {
    public function index() {
        session()->set('test', 'OK');
        return 'Sesja działa: ' . session()->get('test');
    }
}