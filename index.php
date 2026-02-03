<?php
$path = "http://localhost/gestion_taches_template/public";
include_once 'includes/header.php';
include_once 'includes/navbar.php';
include_once 'includes/sidebar.php';
include_once 'traitements/requete.php';

$page = isset($_GET["page"]) ? $_GET["page"] : "accueil";
$users = getUsers();

if(file_exists("pages/$page.php")){
    include_once "pages/$page.php";
}else{
    include_once "pages/error404.php";
}
include_once 'includes/footer.php';
?>