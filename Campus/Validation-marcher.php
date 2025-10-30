<?php 
require("../server/index.php");
if($res['role'] != "1"){
	header('location:home');
	exit;
}else{
$update=$db->prepare("UPDATE marché SET validation=? WHERE id_marcher=?");
$update->execute(["1",$_GET['id_marcher']]);
header('location:admin-article');
exit;
}