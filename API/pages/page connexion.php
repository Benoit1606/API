<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8"/>
		<title>Page de connexion</title>
		<link rel="stylesheet" type="text/css" href="../css/style.css"/>
	</head>
	<body>
		<?php
		$identifiant=isset($_POST["identifiant"])?$_POST["identifiant"]:"";
		$mdp=isset($_POST["mdp"])?$_POST["mdp"]:"";
		require_once("../config/database.php");
		session_start();
		?>
		
		<div id="menu">
			<a  href="../">ACCUEIL | </a>
			<a  href="consultation.php">CONSULTATION | </a>
			<a  href="creation.php">CREATION</a>
		</div>
		
		<div class="formulaire">
		<form method=post>
		 Identifiant : 
		<input type="text" name="identifiant" value="<?php echo $identifiant; ?>" required /> <br/>
		Mot de passe :
		<input type="password" name="mdp" value="" required /> <br/>
		<input type="submit" value="Se connecter"/> 
		</form>
		<a  href="page creation compte.php">Créer un compte ? </a>
		</div>
		
		<?php
		$sql = "SELECT login_utilisateur,mdp_utilisateur FROM utilisateur"; 
		$sth = $db->prepare($sql); 
		$sth->execute();
		$code= 0;
		while (($code==0) && $ligne = $sth->fetch(PDO::FETCH_ASSOC)) { 
			if (($ligne['login_utilisateur']== $identifiant) and ($ligne['mdp_utilisateur'] == $mdp)){ 
				$code = 1;
				}
			else if (($ligne['mdp_utilisateur'] == $mdp) or ($ligne['login_utilisateur'] == $identifiant)){
				$code = 2;
				}
			}
		
		if ($code==2) {
			echo "login ou mdp erroné ";
			}
		else if ($code==1) {
			$_SESSION['name']=$identifiant ;
			header("location: ../"); 
			
		}
		?>
		
	</body>
</html>