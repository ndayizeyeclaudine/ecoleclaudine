<?php
$hostname=("localhost");
$dbname=("ecoleclaudine");
$password=();
$username=("root");
$conn =new PDO("Mysql:host=$hostname;dbname=$dbname",$password,$username);
$conn->SetAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

?>