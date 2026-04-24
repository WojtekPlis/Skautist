<?php
namespace App\Controllers;

class DebugController extends BaseController {
    public function test() {
        // Wymuś wyświetlanie błędów
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
        
        echo "<h1>🔍 DIAGNOSTYKA CODEIGNITER</h1><hr>";
        
        // 1. Rozszerzenia PHP
        echo "<h3>1. Rozszerzenia PHP</h3>";
        $exts = ['mysqli', 'intl', 'mbstring', 'json', 'xml'];
        foreach ($exts as $ext) {
            echo extension_loaded($ext) ? "✅ $ext<br>" : "❌ <b>$ext BRAK</b><br>";
        }
        echo "<hr>";
        
        // 2. Połączenie z bazą
        echo "<h3>2. Połączenie z bazą</h3>";
        try {
            $db = \Config\Database::connect();
            echo "✅ Połączono z bazą: <b>" . $db->getDatabase() . "</b><br>";
            $users = $db->table('users')->countAll();
            echo "✅ Tabela 'users': <b>$users rekordów</b><br>";
        } catch (\Exception $e) {
            echo "❌ BŁĄD BAZY: " . $e->getMessage() . "<br>";
        }
        echo "<hr>";
        
        // 3. Sesja (najczęstsza przyczyna 500!)
        echo "<h3>3. Sesja</h3>";
        try {
            session()->set('debug_test', 'OK_' . time());
            echo "✅ Zapis sesji: OK<br>";
            echo "✅ Odczyt sesji: " . session()->get('debug_test') . "<br>";
        } catch (\Exception $e) {
            echo "❌ BŁĄD SESJI: " . $e->getMessage() . "<br>";
            echo "💡 Sprawdź uprawnienia do: <code>writable/session/</code><br>";
        }
        echo "<hr>";
        
        // 4. Załadowanie UserModel
        echo "<h3>4. UserModel</h3>";
        try {
            $model = new \App\Models\UserModel();
            echo "✅ Model załadowany<br>";
            echo "✅ Tabela: <b>" . $model->table . "</b><br>";
        } catch (\Exception $e) {
            echo "❌ BŁĄD MODELU: " . $e->getMessage() . "<br>";
        }
    }
}