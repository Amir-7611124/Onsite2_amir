<?php
    $host = "localhost";
    $db_name = "phpblog";
    $user = "root";
    $password = "";

    try {
        $conn = new PDO("mysql:host=$host;dbname=$db_name" , $user , $password);
    } catch (PDOException $e) {
        echo "Connection Failed: " . $e->getMessage();
    }
?>