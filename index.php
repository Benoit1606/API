<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8"/>
		<title>Page d'accueil</title>
		<link rel="stylesheet" type="text/css" href="css/style.css"/>
	</head>
	<body>
		<?php
			require_once("config/database.php");
			require_once("pages/menu.php");
		?>

		<div class="image">
			<div><b>Bienvenue!</b><br>
			Organisez vos itinéraires et <br>
			retrouvez facilement vos parcours pour profiter<br>
			pleinement de vos ballades.
			</div>
			<form method="post" action="">
				<input type="submit" value="Se connecter"/>
			</form>
		</div>
		
		
		
	</body>
</html>