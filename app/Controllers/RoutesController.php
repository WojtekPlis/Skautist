<?php
namespace App\Controllers;

use App\Models\RouteModel;

class RoutesController extends BaseController {
    
    public function index() {
        $db = \Config\Database::connect();
        $filters = [
            'name'   => $this->request->getGet('name'),
            'status' => $this->request->getGet('status')
        ];

        $query = $db->table('routes')->where('user_id', session()->get('user_id'));
        if ($filters['name']) $query->like('name', $filters['name']);
        if ($filters['status']) $query->where('status', $filters['status']);

        return view('routes/index', [
            'routes'  => $query->get()->getResultArray(),
            'filters' => $filters
        ]);
    }

    public function new() {
        return view('routes/form');
    }

    public function create() {
        if (!$this->validate([
            'name'   => 'required|min_length[3]|max_length[255]',
            'status' => 'required|in_list[draft,active,archived]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new RouteModel())->insert([
            'user_id'     => session()->get('user_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status')
        ]);

        return redirect()->to('/routes')->with('success', 'Trasa dodana pomyślnie');
    }

    public function edit($id) {
        $route = (new RouteModel())
            ->where('id', $id)
            ->where('user_id', session()->get('user_id'))
            ->first();

        if (!$route) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Trasa nie znaleziona lub brak uprawnień');
        }

        return view('routes/form', ['route' => $route]);
    }

    public function update($id) {
        $route = (new RouteModel())
            ->where('id', $id)
            ->where('user_id', session()->get('user_id'))
            ->first();

        if (!$route) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Trasa nie znaleziona lub brak uprawnień');
        }

        if (!$this->validate([
            'name'   => 'required|min_length[3]|max_length[255]',
            'status' => 'required|in_list[draft,active,archived]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new RouteModel())->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status')
        ]);

        return redirect()->to('/routes')->with('success', 'Trasa zaktualizowana');
    }

    /**
     * 🔥 USUWANIE TRASY Z TRANSAKCJĄ SQL (ZADANIE 12)
     */
        /**
     * 🔥 USUWANIE TRASY Z TRANSAKCJĄ SQL (ZADANIE 12) - WERSJA POPRAWIONA
     */
    public function delete($id) {
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');
        
        // 🔐 IDOR: Sprawdź czy trasa należy do użytkownika
        $route = (new RouteModel())
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();
            
        if (!$route) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Trasa nie znaleziona lub brak uprawnień');
        }
        
        // 🔐 SPRAWDŹ ZALEŻNOŚCI: Czy są aktywne sesje gry?
        $activeSessions = $db->table('game_sessions')
            ->where('route_id', $id)
            ->where('status', 'active')
            ->countAllResults();
            
        if ($activeSessions > 0) {
            return redirect()->to('/routes')
                ->with('error', "Nie można usunąć trasy: posiada {$activeSessions} aktywną(e) sesję(e) gry.");
        }
        
        // 🔐 ROZPOCZNIJ TRANSAKCJĘ SQL
        $db->transStart();
        
        // 🔍 DEBUG: Włącz logowanie zapytań (tylko na czas testów!)
        $db->saveQueries = true;
        
        try {
            // 1. Pobierz ID wszystkich punktów tej trasy
            $checkpointIds = $db->table('checkpoints')
                ->select('id')
                ->where('route_id', $id)
                ->get()
                ->getResultArray();
            
            // 2. Jeśli są punkty, usuń ich zadania
            if (!empty($checkpointIds)) {
                $ids = array_column($checkpointIds, 'id');
                // 👇 Proste delete() bez JOIN - bardziej niezawodne w CI4
                $db->table('tasks')->whereIn('checkpoint_id', $ids)->delete();
            }
            
            // 3. Usuń punkty trasy
            $db->table('checkpoints')->where('route_id', $id)->delete();
            
            // 4. Usuń samą trasę
            (new RouteModel())->delete($id);
            
            // 🔍 DEBUG: Jeśli chcesz zobaczyć wykonane zapytania:
            // log_message('info', 'Delete queries: ' . print_r($db->getQueries(), true));
            
        } catch (\Exception $e) {
            // 👇 Rollback przy wyjątku
            $db->transRollback();
            log_message('error', 'Exception in delete transaction route ' . $id . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->to('/routes')
                ->with('error', 'Błąd: ' . $e->getMessage());
        }
        
        // 🔐 ZATWIERDŹ TRANSAKCJĘ
        $db->transComplete();
        
        // Sprawdź status transakcji
        if ($db->transStatus() === false) {
            // 🔍 DEBUG: Zaloguj szczegóły błędu
            $error = $db->error(); // ['code' => ..., 'message' => ...]
            log_message('error', 'Transaction failed for route ' . $id . ': ' . $error['message'] . ' (code: ' . $error['code'] . ')');
            
            return redirect()->to('/routes')
                ->with('error', 'Nie udało się usunąć trasy: ' . $error['message']);
        }
        
        return redirect()->to('/routes')
            ->with('success', 'Trasa i powiązane dane zostały usunięte.');
    }
}