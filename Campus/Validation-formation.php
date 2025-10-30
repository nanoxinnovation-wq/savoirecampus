<?php 
require("../server/index.php");
if($res['role'] != "1"){
	header('location:home');
	exit;
}else{
$update=$db->prepare("UPDATE cours SET validation=? WHERE id_produit=?");
$update->execute(["1",$_GET['id_formation']]);
header('location:admin-formation');
exit;
}