<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8"/>
		<title>Page d'accueil</title>
		<link rel="stylesheet" type="text/css" href="css/style.css"/>
	</head>
	<body>
		<?php
			$name=isset($_SESSION["name"])?$_SESSION["name"]:"";
			session_start();
			require_once("config/database.php");
			if ('name' != null) {
			echo $name;
			}
		?>
		<div id="menu">
			<a href="index.php">ACCUEIL | </a>
			<a href="pages/consultation.php">CONSULTATION | </a>
			<a href="pages/creation.php">CREATION</a>
		</div>
	</body>
</html>