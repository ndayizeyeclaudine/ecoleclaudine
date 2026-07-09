<?php 
include("connexion.php")
if(isset($_POST['save'])){
    $Nom=$_POST['nom_etudiant'];
    $Prenom=$_POST['prenom_etudiant'];
    $Adresse=$_POST['adresse_etudiant'];
    $Email=$_POST['email_etudiant'];
    $Date=$_POST['date_etudiant'];

$insert="INSERT INTO ecoleclaudine('nom_etudiant','prenom_etudiant','adresse_etudiant','email_etudiant','date_etudiant') values(' $Nom','$Prenom',' $Adresse','$Email',' $Date')";
if($conn->exec($insert)) {
    echo"<script>Alert ('insertion avec success') </script>";
    header(Location:index.php);
} else { echo" <script> Alert('erreur d'insertion')</script>";

}

}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Etudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section>
         <form action="" method="POST">
            <h1>Inscription des étudiants</h1><hr>
            Nom <br>
             <input type="text" name="nom_etudiant"><br> <br>
             Prenom <br>
             <input type="text" name="prenom_etudiant"><br><br>
             Adresse <br>
             <input type="text" name="adresse_etudiant"> <br><br>
             Email <br>
             <input type="email" name="email_etudiant"> <br><br>
             Date de naissance
             <input type="date" name="date_etudiant" id="">
            <button type="submit" name ="save">enregistrer</button>
             

        </form>
    

     </section>
   
</body>
</html>