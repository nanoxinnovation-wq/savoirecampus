<?php 
if(!empty($_COOKIE['209f4226d4ca0e91af3607674c06a9bc']) && !empty($_COOKIE['6e1c1e0942289efc7f35b10478a46bca']) && !empty($_COOKIE['94a08da1fecbb6e8b46990538c7b50b2'])&& !empty($_COOKIE['aee37c30f5d091a495526f636a3527bb']) && !empty($_COOKIE['4d5128a0522bb517fc215145c8c43428'])){
	$_SESSION['id_unique']=$_COOKIE['6e1c1e0942289efc7f35b10478a46bca'];
	$_SESSION['token']=$_COOKIE['94a08da1fecbb6e8b46990538c7b50b2'];
	$_SESSION['nom']=$_COOKIE['aee37c30f5d091a495526f636a3527bb'];
	$_SESSION['prenom']=$_COOKIE['209f4226d4ca0e91af3607674c06a9bc'];
	$_SESSION['numero']=$_COOKIE['4d5128a0522bb517fc215145c8c43428'];

}