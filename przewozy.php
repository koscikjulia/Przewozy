<?php
$polaczenie = new mysqli("localhost", "root", "", "przewozy");

if ($polaczenie->connect_error) {
    die("Błąd połączenia: " . $polaczenie->connect_error);
}


if (isset($_GET['usun_id'])) {
    $idDoUsuniecia = intval($_GET['usun_id']);
    $zapytanieUsun = "DELETE FROM zadania WHERE id_zadania = $idDoUsuniecia";
    $polaczenie->query($zapytanieUsun);
    header("Location: lista_zadan.php");
    exit();
}

$zapytanie = "SELECT id_zadania, zadanie, data FROM zadania";
$wynik = $polaczenie->query($zapytanie);

echo "<h2>Lista zadań</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Zadanie</th><th>Data</th><th>Akcja</th></tr>";

if ($wynik->num_rows > 0) {
    while ($wiersz = $wynik->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($wiersz['zadanie']) . "</td>";
        echo "<td>" . htmlspecialchars($wiersz['data']) . "</td>";
        echo "<td><a href='lista_zadan.php?usun_id=" . $wiersz['id_zadania'] . "' onclick='return confirm(\"Czy na pewno chcesz usunąć to zadanie?\");'>Usuń</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>Brak zadań w bazie.</td></tr>";
}

echo "</table>";

$polaczenie->close();
?>