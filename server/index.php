<?php 

require('db.php');
if(!isset($_SESSION['id_unique'])){
  header('location:../Campus/deconnexion');
  exit;
}
$res=$db->prepare('SELECT * FROM utilisateur WHERE id_unique=? AND token=?');
$res->execute([$_SESSION['id_unique'],$_SESSION['token']]);
$res=$res->fetch();


if($_SESSION['token'] != $res['token']){
    header('location:../Campus/deconnexion');
  exit;
}


// verifions si l'étudiant a bien remplie le champs filiére et activité
if($res['filière'] ==""){
  if($res['activité'] ==""){
  header('location:../auth/information');
  exit;
}
}
// vérifions si l'utilisateur a fait sont abonnement on le previent que sont abonnement à été validé avec success
if($res['abonement'] !=""){
  if($res['valide'] =="0"){
  header('location:valide');
  exit;
}
}else{
  //on fait rien
}

$jour1=time()-strtotime($res['abonement']);
$jour=floor($jour1/86400)*(-1);
if($jour==0){
  $up=$db->prepare('UPDATE utilisateur SET abonement=? , prix=? , valide=? WHERE id_unique=? AND token=?');
  $up->execute([null,1200,0,$_SESSION['id_unique'],$_SESSION['token']]);
}
?>