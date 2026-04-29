<?php
namespace App\Controllers;

class SearchController extends BaseController {
    
    /**
     * 🔍 Wyszukiwanie pełnotekstowe z paginacją (Zadanie 13)
     * Przeszukuje trasy i karty jednocześnie, łączy wyniki, paginuje, podświetla frazę
     */
    public function index() {
        $phrase = trim($this->request->getGet('q') ?? '');
        $page   = max(1, (int)$this->request->getGet('page', 1));
        $perPage = 10;
        $offset  = ($page - 1) * $perPage;
        $userId  = session()->get('user_id');

        // Jeśli brak frazy, pusty wynik
        if ($phrase === '') {
            return view('search/index', [
                'results' => [],
                'pager'   => null,
                'phrase'  => ''
            ]);
        }

        $db = \Config\Database::connect();
        $likePhrase = '%' . $phrase . '%';

        // 🔍 UNIA: Łączymy trasy i karty w jeden zestaw wyników
        $sql = "SELECT 'route' as type, id, name as title, description as content, created_at
                FROM routes
                WHERE user_id = ? AND (name LIKE ? OR description LIKE ?)
                UNION ALL
                SELECT 'card' as type, id, title, content, created_at
                FROM cards
                WHERE deck_id IN (SELECT id FROM decks WHERE user_id = ?) 
                  AND (title LIKE ? OR content LIKE ?)
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?";

        $query = $db->query($sql, [
            $userId, $likePhrase, $likePhrase,
            $userId, $likePhrase, $likePhrase,
            $perPage, $offset
        ]);
        $results = $query->getResultArray();

        // 🔢 Pobierz całkowitą liczbę wyników dla paginacji
        $countSql = "SELECT COUNT(*) as total FROM (
                        SELECT id FROM routes WHERE user_id = ? AND (name LIKE ? OR description LIKE ?)
                        UNION ALL
                        SELECT id FROM cards WHERE deck_id IN (SELECT id FROM decks WHERE user_id = ?) 
                          AND (title LIKE ? OR content LIKE ?)
                     ) as combined";
        $total = $db->query($countSql, [
            $userId, $likePhrase, $likePhrase,
            $userId, $likePhrase, $likePhrase
        ])->getRow()->total;

        // 📄 Konfiguracja pagera CodeIgniter
        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        // ✨ Podświetlanie frazy (XSS-safe)
        $safePhrase = esc($phrase);
        foreach ($results as &$row) {
            $row['title']   = str_replace($safePhrase, "<mark>{$safePhrase}</mark>", esc($row['title']));
            $row['content'] = str_replace($safePhrase, "<mark>{$safePhrase}</mark>", esc($row['content'] ?? ''));
        }

        return view('search/index', [
            'results' => $results,
            'pager'   => $pager,
            'phrase'  => $phrase
        ]);
    }
}