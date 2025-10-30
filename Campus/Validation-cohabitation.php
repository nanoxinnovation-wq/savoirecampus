<?php 
require("../server/index.php");
if($res['role'] != "1"){
	header('location:home');
	exit;
}else{
$update=$db->prepare("UPDATE cohabitation SET validation=? WHERE id_habitation=?");
$update->execute(["1",$_GET['id_cohabitation']]);
header('location:admin-cohabitation');
exit;
}