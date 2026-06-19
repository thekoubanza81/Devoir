<?php

    //Requete d'affichage des données
    $Req="Select* FROM etudiant order by Nom asc";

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
?>