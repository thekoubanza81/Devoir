<?php
    include'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devoir</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body>
    <header>
        <div class="alert alert-success">
            <h3>Devoir PHP</h3>
            <hr>
            <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae autem ipsam doloribus saepe totam possimus officia doloremque quia sequi iure eius blanditiis explicabo quaerat maxime beatae, eligendi ab incidunt non!
            </p>
        </div>
    </header>

    <section class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group">
                    <div class="list-group-item active" style="background:#073;">
                       <center><h5>MENU DU SITE</h5></center>
                    </div>
                    <div class="list-group-item<?php if(isset($_GET["page"])){if($_GET["page"]=="home"){echo" active";}} ?>"><a href="?page=home" style="color:orange">ACCUEIL</a></div>
                    <div class="list-group-item<?php if(isset($_GET["page"])){if($_GET["page"]=="search"){echo" active";}} ?>"><a href="?page=search" style="color:orange">RECHERCHE</a></div>
                    <div class="list-group-item<?php if(isset($_GET["page"])){if($_GET["page"]=="add"){echo" active";}} ?>"><a href="?page=add" style="color:orange">ENREGISTREMENT</a></div>
                    <div class="list-group-item<?php if(isset($_GET["page"])){if($_GET["page"]=="modif"){echo" active";}} ?>"><a href="?page=modif" style="color:orange">MODIFICATION</a></div>
                </div>
            </div>

            <div class="col-md-9">
                <div>
                    <h1 class="alert alert-danger"><center>Bienvenu sur mon site</center></h1>
                    <?php

                        //Choix du fichier à charger
                        if(isset($_GET["page"])){
                            if($_GET["page"]=="home"){
                                include'accuel.php';
                            }
                            if($_GET["page"]=="add"){
                                include'insert.php';
                            }
                            if($_GET["page"]=="search"){
                                include'recherche.php';
                            }
                            if($_GET["page"]=="modif"){
                                include'modif.php';
                            }
                        }

                    ?>
                </div>
            </div>
        </div>
    </section>
</body>
</html>