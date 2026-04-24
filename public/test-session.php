<?php
// Czysty PHP bez CodeIgniter - test sesji
session_start();

echo "<h1>TEST SESJI</h1>";

// Spróbuj zapisać
$_SESSION['test'] = 'OK_' . time();
echo "✅ Zapisano sesję<br>";

// Spróbuj odczytać
echo "✅ Odczytano: " . $_SESSION['test'] . "<br>";

// Sprawdź ścieżkę
echo "📁 Ścieżka sesji: " . session_save_path() . "<br>";

// Sprawdź uprawnienia
$path = session_save_path();
if (is_writable($path)) {
    echo "✅ Folder jest zapisywalny<br>";
} else {
    echo "❌ Folder NIE jest zapisywalny!<br>";
}