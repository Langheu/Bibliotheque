<?php
// $host = 'localhost';
// $dbname = 'library'; 
// $username = 'root';
// $password = ''; 

// try {

//     $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    

//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//     $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
// } catch (PDOException $e) {

//     die("Erreur de connexion : " . $e->getMessage());
// }

$db = mysqli_connect("localhost","root","", "library1");
if(!$db){
        die("connection failed :" . mysqli_connect_error());
}


?>