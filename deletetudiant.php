<?php
include("connexion.php");

$idetu=$_GET['id'];
$req="delete FROM etudiant where id_etudiant=$idetu";
if($conn->exec($req)){
    echo "<script> alert('suppression avec succes')</script>";
    header("Location:index.php");
}else{
    echo"<script> alert('erreurde suppession')";

    }





?>