<?php

$host = "localhost";
$user = "root";
$pass = "101510";
$port = "3306";

try {
    $conn = new PDO("mysql:host=$host;port=$port", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h3>Connected Successfully</h3>";

    $stmt = $conn->query("SHOW DATABASES;");
    echo "<ul>";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<li>" . $row["Database"] . "</li>";
    }

    echo "</ul>";

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
