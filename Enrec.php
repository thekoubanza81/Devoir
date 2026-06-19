<?php
    include'connect.php';

    if(isset($_POST["Nom"]) and isset($_POST["Prenom"]) and isset($_POST["Sexe"]) and isset($_POST["DateNaiss"]) and isset($_POST["LieuNaiss"]) and isset($_POST["Nationalite"])){
        $Nom=$_POST["Nom"];
        $Prenom=$_POST["Prenom"];
        $Sexe=$_POST["Sexe"];
        $DateNaiss=$_POST["DateNaiss"];
        $LieuNaiss=$_POST["LieuNaiss"];
        $Nationalite=$_POST["Nationalite"];
        $Donnee->exec("INSERT INTO etudiant values(NULL,'$Nom','$Prenom','$Sexe','$DateNaiss','$LieuNaiss','$Nationalite')");
       
       //Rediriger vers le formulaire d'enregistrement
        header("location:".$_SERVER["HTTP_REFERER"]);
    }
?>