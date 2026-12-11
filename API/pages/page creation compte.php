<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8"/>
		<title>Page de connexion</title>
		<link rel="stylesheet" type="text/css" href="../css/style.css"/>
	</head>
	<body>
		<?php
		$email=isset($_POST["email"])?$_POST["email"]:"";
		$pseudo=isset($_POST["pseudo"])?$_POST["pseudo"]:"";
		$mdp1=isset($_POST["mdp1"])?$_POST["mdp1"]:"";
		$mdp2=isset($_POST["mdp2"])?$_POST["mdp2"]:"";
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
		Pseudo :
		<input type="text" name="pseudo" value="<?php echo $pseudo; ?>" required /> <br/>
		Mail :
		<input type="email" name="email" value="<?php echo $email; ?>" required /> <br/>
		
		Mot de passe :
		<input type="password" name="mdp1" value="" required /> <br/>
		Confirmez le Mot de passe :
		<input type="password" name="mdp2" value="" required /> <br/>
		<input type="submit" value="Créer un compte" />
		</form>
		<a  href="page connexion.php">Se connecter </a>
		</div>
		
		<?php
		$sql = "SELECT pseudo_utilisateur,mail_utilisateur FROM utilisateur"; 
		$sth = $db->prepare($sql); 
		$sth->execute();
		$code= 0;
		if (($mdp1 == $mdp2) && ($mdp1!="")&& ($mdp2!=""))  {
			while (($code==0) && $ligne = $sth->fetch(PDO::FETCH_ASSOC)) { 
				if ($ligne['pseudo_utilisateur']== $pseudo){ 
					$code = 1;
					}
				if ($ligne['mail_utilisateur'] == $email){
					$code = 2;
					}
				}
			
			if ($code == 0)  {
				$sql = "INSERT INTO utilisateur (pseudo_utilisateur, mail_utilisateur, mdp_utilisateur, login_utilisateur)
            VALUES (:pseudo_utilisateur, :mail_utilisateur, :mdp_utilisateur, :login_utilisateur)";
				$sth = $db->prepare($sql);
				$sth->execute(array( 
					':pseudo_utilisateur' => $pseudo, 
					':mail_utilisateur' => $email, 
					':mdp_utilisateur' => $mdp1 ,
					':login_utilisateur' => $pseudo,
					)); 
				echo "Compte créer";
				$_SESSION['name']=$identifiant ;
				header("location: ../"); 
				}
				
				
			else if ($code==1) {
				echo "pseudo deja utilsé ";
				}
			else if ($code==2){
			echo "email deja utilsé ";
			}
		}
		else if (($mdp1!="")&& ($mdp2!="")){
			echo "les mot de passe ne correspondent pas ";
			}
		?>
	</body>
</html>