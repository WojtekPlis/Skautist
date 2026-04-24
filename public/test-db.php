<?php
// Czyste PHP - test bazy
echo "<h1>TEST BAZY DANYCH</h1>";

$mysqli = new mysqli("127.0.0.1", "root", "", "skautist");

if ($mysqli->connect_error) {
    die("❌ Błąd połączenia: " . $mysqli->connect_error);
}

echo "✅ Połączono z bazą<br>";

// Sprawdź tabelę users
$result = $mysqli->query("SELECT COUNT(*) as count FROM users");
$row = $result->fetch_assoc();
echo "✅ Tabela 'users' ma <b>" . $row['count'] . "</b> rekordów<br>";

// Sprawdź czy jest admin
$result = $mysqli->query("SELECT email FROM users WHERE email='admin@skaut.pl'");
if ($result->num_rows > 0) {
    echo "✅ Użytkownik admin@skaut.pl istnieje<br>";
} else {
    echo "❌ Użytkownik admin@skaut.pl NIE istnieje<br>";
}

$mysqli->close();