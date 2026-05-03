<?php
$titre = "404";
include "include/functions.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<title>Page introuvable – Jenck Franer</title>
	<link href="css/bootstrap.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500&family=Lora:ital,wght@0,400;0,700;1,400;1,700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
	<link href="css/font-awesome.css" rel="stylesheet">
	<link href="css/icomoon.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
	<meta name="robots" content="noindex, nofollow"/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
	<link rel="icon" type="image/png" href="favicon.ico">
</head>
<body class="home">
<div class="page-wrapper body_wrapper">
<?php include "include/header.php"; ?>

	<section class="error-section" style="padding: 120px 0; text-align:center;">
		<div class="auto-container">
			<h3><span class="theme_color" style="font-size:80px; display:block; font-family:'Lora', serif;">404</span>
				Page introuvable</h3>
			<div class="text" style="margin-top:20px; font-size:17px;">
				Cette page n'existe pas ou a été déplacée.<br>
				Revenez à notre <a href="./">page d'accueil</a> ou <a href="contact.php">contactez-nous</a>.
			</div>
		</div>
	</section>

<?php include "include/footer.php"; ?>
</div>
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>
<script src="js/jquery.js"></script>
<script defer src="js/script.js"></script>
</body>
</html>
