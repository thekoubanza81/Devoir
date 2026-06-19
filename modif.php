<?php

    if(isset($_GET["nm"])){
        if(isset($_POST["Modifier"])){
            $Donnee->exec("UPDATE `etudiant` SET `Nom` = '".$_POST["Nom"]."', `Prenom` = '".$_POST["Prenom"]."', `Sexe` = '".$_POST["Sexe"]."', `DateNaiss` = '".$_POST["DateNaiss"]."', `LieuNaiss` = '".$_POST["LieuNaiss"]."', `Nationalite` = '".$_POST["Nationalite"]."' WHERE `etudiant`.`Num` =".$_GET["nm"]);
        }
    
        if(isset($_POST["Supprimer"])){
            $Donnee->exec("Delete from etudiant where Num='".$_GET["nm"]."'");
        }
    }


    $Nom="";
    $Prenom="";
    $Sexe="";
    $DateNaiss="";
    $LieuNaiss="";
    $Nationalite="";

    if(isset($_GET["nm"])){
        $Data=$Donnee->query("select*from etudiant where Num='".$_GET["nm"]."'");
        
        foreach($Data as $Item){
            $Nom=$Item[1];
            $Prenom=$Item[2];
            $Sexe=$Item[3];
            $DateNaiss=$Item[4];
            $LieuNaiss=$Item[5];
            $Nationalite=$Item[6];
        }

    }
?>

<div class="row">
    <div class="col-md-6">
    <?php

//Requete d'affichage des données
$Req="Select* FROM etudiant order by Nom asc";

//Execution de la requete
$Data=$Donnee->query($Req);

//Debut du Tableau
echo'<table class="table" style="overflow:auto;" border=1>';

echo'<tr style="background:green;color:#fff;"><td>NOM</td><td>PRENOM</td></td>';
foreach($Data as $Item){
    //Chargement des données du tableau
    echo'<tr>';

    echo'<td><a href="?page=modif&nm='.$Item[0].'">'.$Item[1].'</a></td>';
    echo'<td>'.$Item[2].'</td>';
  
    echo'</tr>';
}

//Fermeture du tableau
echo'</table>';
?>
    </div>
    <div class="col-md-6">
        <form action="Enrec.php" method="post">
            <label for="">NOM</label>
            <input type="text" name="Nom" placeholder="Nom" class="form-control" value="<?php echo $Nom; ?>" required>
            <label for="">PRENOM</label>
            <input type="text" name="Prenom" placeholder="Prenom" class="form-control" value="<?php echo $Prenom; ?>" required>
            <label for="">SEXE</label>
            <input type="text" name="Sexe" placeholder="Sexe" class="form-control" value="<?php echo $Sexe; ?>" required>
            <label for="">DATE DE NAISSANCE</label>
            <input type="text" name="DateNaiss" placeholder="Date de naissance" class="form-control" value="<?php echo $DateNaiss; ?>" required>
            <label for="">LIEU DE NAISSANCE</label>
            <input type="text" name="LieuNaiss" placeholder="Lieu de naissance" class="form-control" value="<?php echo $LieuNaiss; ?>" required>
            <label for="">NATIONALITE</label>
            <input type="text" name="Nationalite" placeholder="Nationalité" class="form-control" value="<?php echo $Nationalite; ?>" required>
            <br>
            <input type="submit" value="Modifier" namee="Modification" class="btn btn-warning">
            <input type="submit" value="Supprimer" namee="Suppression" class="btn btn-danger">
        </form>  
    </div>
</div>