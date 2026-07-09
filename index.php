<?php
include("connexion.php");
$select?=" SELECT * FROM etudiant";
$dataetudiant=$conn->query($select);
$one=$dataetudiant-> fetch All();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listes des etudiants</title>

</head>
<body>
<thead>
    <table>
        <tr>
        <th> Nom</th>
        <th>Prenom</th>
        <th> Adresse</th>
        <th>Email </th>
        <th>Date de naissance </th>
        <th colspan="2"> Actions</th>
        
    </tr>
</thead>
</thead>
<tbody>
<?php foreach($etudiant as $menu):?>
    
    <tr>
    <td> <?= $_menu['id_etudiant'] ?></td>
    <td> <?=$_menu['nom_etudiant']?> </td>
    <td>  <?=$_menu['prenon_etudiant']?></td>
    <td> <?=$_menu['adresse_etudiant']?></td>
    <td> <?= $_menu['email_etudiant']?></td>
    <td><?=$_menu['date_naissance']?> </td>
    <td><a href="editeretudiant.php?id=<?=$_menu['id_etudiant']?>"> editer</a></td>
    <td><a href="deletetudiant.php?id=<?=$_menu['id_etudiant']?" onclick ="confirm('voulez-vous supprimer cet etudiant')">supprimer</a></td>
        
       
</tr>
    <?php endforeach;?>

</tbody>
    
</body>
</table>
</html>