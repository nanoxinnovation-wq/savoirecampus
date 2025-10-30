<?php 
require("../server/index.php");
if($res['role'] != "1"){
	header('location:home');
	exit;
}else{
$update=$db->prepare("UPDATE covoiturage SET validation=? WHERE id_unique=?");
$update->execute(["1",$_GET['id_covoiturage']]);
header('location:admin-covoiturage');
exit;
}