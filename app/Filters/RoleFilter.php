<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface {
    public function before(RequestInterface $request, $arguments = null) {
        // 1. Sprawdź czy użytkownik jest zalogowany
        if (!session()->has('user_id')) {
            return redirect()->to('/login')->with('error', 'Musisz się zalogować');
        }
        
        // 2. Jeśli filtr ma wymagane role (np. ['admin'])
        if ($arguments) {
            $userRole = session()->get('role');
            if (!in_array($userRole, $arguments)) {
                // 👇 403 Forbidden, a NIE redirect do loginu (wymóg zadania!)
                return service('response')->setStatusCode(403)->setBody('Brak uprawnień do tej operacji (403 Forbidden)');
            }
        }
    }
    
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {
        // Nic nie robimy po wykonaniu
    }
}