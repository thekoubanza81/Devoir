

<form action="" method="post">

<select name="Cat">
    <option value="Tout">Tout</option>
    <option value="Nom">Nom</option>
    <option value="Prenom">Prenom</option>
    <option value="Nationalite">Nationalite</option>
</select>
<input type="text" name="Rechercher" placeholder="Rechercher..." required>
<input type="submit" value="Go" name="Valider">
</form>
<?php

    //Requete d'affichage des données
    $Req="";

    if(isset($_POST["Valider"])){
        if($_POST["Cat"]=="Nom"){
            $Req="select* from etudiant where Nom like'%".$_POST["Rechercher"]."%'";
        }
        if($_POST["Cat"]=="Prenom"){
            $Req="select* from etudiant where Prenom like'%".$_POST["Rechercher"]."%'";
        }
        if($_POST["Cat"]=="Nationalite"){
            $Req="select* from etudiant where Nationalite like'%".$_POST["Rechercher"]."%'";
        }
        if($_POST["Cat"]=="Tout"){
            $Req="select* from etudiant where Nom like'%".$_POST["Rechercher"]."%' or  Prenom like'%".$_POST["Rechercher"]."%' or  Nationalite like'%".$_POST["Rechercher"]."%' ";
        }
    }


    if($Req!=""){

    //Execution de la requete
    $Data=$Donnee->query($Req);

    //Debut du Tableau
    echo'<table class="table" style="overflow:auto;" border=1>';

    echo'<tr style="background:green;color:#fff;"><td>NOM</td><td>PRENOM</td><td>SEXE</td><td>LIEU DE NAISSANCE</td><td>NATIONALITE</td></td>';
    foreach($Data as $Item){
        //Chargement des données du tableau
        echo'<tr>';

        echo'<td>'.$Item[1].'</td>';
        echo'<td>'.$Item[2].'</td>';
        echo'<td>'.$Item[3].'</td>';
        echo'<td>'.$Item[5].'</td>';
        echo'<td>'.$Item[6].'</td>';

        echo'</tr>';
    }

    //Fermeture du tableau
    echo'</table>';

}
?>