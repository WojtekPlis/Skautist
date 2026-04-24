<?php
namespace App\Controllers;

class TestPostController extends BaseController {
    public function debug() {
        // To się wyświetli, jeśli POST dotarł do kontrolera
        return 'POST DOTARŁ! Dane: ' . json_encode($this->request->getPost());
    }
}