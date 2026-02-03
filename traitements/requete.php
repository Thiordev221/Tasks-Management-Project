<?php
include_once 'db.php';
function getUsers(){
    global $pdo;
    $req = "SELECT * FROM `user` ORDER BY prenom";
    $exe = $pdo->query($req);
    return $exe->fetchAll();
    }
    
function addUser($prenom, $nom, $login, $role, $password){
    global $pdo;
    // $req = "INSERT INTO `user` (prenom=:prenom, nom=:nom, login=:login, role=:role,
    //  password=:password)";
    //  $exe = $pdo->query($req);
    //  $pdo->bindParam(":prenom", $prenom);
    //  $pdo->bindParam(":nom", $nom);
    //  $pdo->bindParam(":login", $login);
    //  $pdo->bindParam(":role", $role);
    //  $pdo->bindParam(":password", $password);
    $req = "INSERT INTO `user` (prenom=?, nom=?, login=?, role=?,
     password=?)";
    $stmt = $pdo->prepare($req);
    $stmt = $stmt->execute([$prenom, $nom, $login, $role, $password]);
    return $stmt;
}
?>