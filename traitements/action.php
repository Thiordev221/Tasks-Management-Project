<?php
    include_once 'requete.php';

    $utilisateur_a_modifier = null;
    if (isset($_GET['modifier'])) {

    }

    if (isset($_GET['ajouter'])){
        $utilisateur_a_modifier = null;
        $prenom = htmlspecialchars($_POST['prenom']);
        $nom = htmlspecialchars($_POST['nom']);
        $login = htmlspecialchars($_POST['login']);
        $role = htmlspecialchars($_POST['role']);
        $password = htmlspecialchars($_POST['password']);

        addUser($prenom, $nom, $login, $role, $password);
        header("Location: ../pages/indexUser.php");
        exit();
    }
    $users = getUsers();

?>