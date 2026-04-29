<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class ReportsController extends BaseController {
    
    /**
     * Widok raportu z agregatami (Zadanie 15)
     */
    public function index($routeId) {
        $db = \Config\Database::connect();
        
        // 1. Sprawdź czy trasa należy do użytkownika (bezpieczeństwo!)
        $route = $db->table('routes')
                    ->where('id', $routeId)
                    ->where('user_id', session()->get('user_id'))
                    ->get()
                    ->getRow();
                    
        if (!$route) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Trasa nie znaleziona lub brak dostępu');
        }

        // 2. Pobierz agregaty (SUMA punktów, LICZBA zadań per typ)
        $stats = $db->table('tasks')
            ->select('
                SUM(points) as total_points,
                COUNT(*) as total_tasks,
                SUM(CASE WHEN verification_type = "qr" THEN 1 ELSE 0 END) as count_qr,
                SUM(CASE WHEN verification_type = "quiz" THEN 1 ELSE 0 END) as count_quiz,
                SUM(CASE WHEN verification_type = "photo" THEN 1 ELSE 0 END) as count_photo,
                SUM(CASE WHEN verification_type = "gps" THEN 1 ELSE 0 END) as count_gps
            ')
            ->join('checkpoints', 'checkpoints.id = tasks.checkpoint_id')
            ->where('checkpoints.route_id', $routeId)
            ->get()
            ->getRow();

        // 3. Pobierz listę punktów posortowaną malejąco według sumy punktów ich zadań
        $pointsRanked = $db->table('checkpoints')
            ->select('checkpoints.name as checkpoint_name, SUM(tasks.points) as checkpoint_sum_points')
            ->join('tasks', 'tasks.checkpoint_id = checkpoints.id', 'left')
            ->where('checkpoints.route_id', $routeId)
            ->groupBy('checkpoints.id')
            ->orderBy('checkpoint_sum_points', 'DESC')
            ->get()
            ->getResult();

        return view('reports/index', [
            'route' => $route,
            'stats' => $stats,
            'pointsRanked' => $pointsRanked
        ]);
    } // 👈 TUTAJ BRAKOWAŁO ZAMYKAJĄCEGO NAWIASU!

    /**
     * Eksport raportu sesji do CSV (Zadanie 20)
     * Generuje plik z zadaniami z wybranej trasy
     */
    public function export($routeId) {
        $db = \Config\Database::connect();
        
        // 1. Sprawdź czy trasa należy do użytkownika (bezpieczeństwo!)
        $route = $db->table('routes')
                    ->where('id', $routeId)
                    ->where('user_id', session()->get('user_id'))
                    ->get()
                    ->getRow();
                    
        if (!$route) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Trasa nie znaleziona');
        }

        // 2. Pobierz dane: JOIN przez tabele
        $data = $db->table('tasks')
            ->select('checkpoints.name as checkpoint_name, tasks.name as task_name, tasks.verification_type, tasks.points')
            ->join('checkpoints', 'checkpoints.id = tasks.checkpoint_id')
            ->join('routes', 'routes.id = checkpoints.route_id')
            ->where('routes.id', $routeId)
            ->orderBy('checkpoints.order_index', 'ASC')
            ->get()
            ->getResultArray();

        // 3. Nagłówki HTTP dla pobierania pliku
        $filename = 'raport_' . url_title($route->name) . '_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        // 4. Otwórz output PHP jako strumień CSV
        $output = fopen('php://output', 'w');
        
        // Dodaj BOM dla poprawnego wyświetlania polskich znaków w Excelu
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // 5. Nagłówek tabeli CSV
        fputcsv($output, ['Punkt kontrolny', 'Nazwa zadania', 'Typ weryfikacji', 'Punkty'], ';');
        
        // 6. Wiersze z danymi
        foreach ($data as $row) {
            fputcsv($output, [
                $row['checkpoint_name'],
                $row['task_name'],
                $row['verification_type'],
                $row['points']
            ], ';');
        }
        
        // 7. Zamknij strumień i zakończ skrypt
        fclose($output);
        exit;
    }
}