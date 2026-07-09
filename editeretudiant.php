
<?php
include("connexion.php");
$idetu=$_GET['id'];
$select="SELECT *FROM etudiant where id_etudiant=$idetu";
$one=$etudiant->query($select);
$etudiant=$conn->fetch();
if(isset($_POST['modifier'])) {

$Nom=$_POST['nom_etudiant'];
$prenom=$_POST['prenom_etudiant'];
$Adresse=$_POST[adresse_etudiant];
$Email=$_POST['email_etudiant'];
$Date=$_POST['date_etudiant'];

$UPDATE="update etudiant set nom_etudiant='$Nom',prenom_etudiant='$Prenom',adresse_etudiant='$Adresse',email_etudiant='$Email',date_etudiant='$Date'";
if($conn->exec($UPDATE)){
echo"<script> alert ('modification reussi')</script>";
header("Location:index");
}else{ echo" <script> alert('echec de modification')" ;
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
            <label for="nom_etudiant">Nom</label><br>
             <input type="text" name="nom_etudiant" id="nom_etudiant"><br> <br>
             <label for="renom_etudiant">Prenom</label> <br>
             
             <input type="text" name="prenom_etudiant" id="prenom_etudiant"><br><br>
             <label for="adresse_etudiant">Adresse</label><br>
             <input type="text" name="adresse_etudiant" id="adresse_etudiant"> <br><br>
             <label for="email_etudiant">Email</label><br>
             <input type="email" name="email_etudiant" id="email_etudiant"> <br><br>
             <label for="date_etudiant"> Date de naissance</label><br>
             <input type="date" name="date_etudiant" id="date_etudiant"><br>
            <button type="submit" name ="modifier" id="editer">modifier</button>
             

        </form>
    

     </section>
   
</body>
</html>