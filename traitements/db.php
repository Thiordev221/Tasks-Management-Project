<?php
$localhost = "localhost";
$username = "root";
$password = "";
$db_name = "gestionTaches";

try {
    $pdo = new PDO(
        "mysql:host=$localhost;dbname=$db_name;charset=utf8",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

?>