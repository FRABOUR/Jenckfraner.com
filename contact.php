<?php
$titre = "contact";
include "include/functions.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<title>Contact – Jenck Franer</title>
	<link href="css/bootstrap.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500&family=Lora:ital,wght@0,400;0,700;1,400;1,700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
	<link href="css/font-awesome.css" rel="stylesheet">
	<link href="css/icomoon.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
	<meta name="description" content="Contactez les auteurs Jenck Franer pour des dédicaces, partenariats ou toute demande littéraire."/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
	<link rel="icon" type="image/png" href="favicon.ico">
</head>
<body class="home">
<div class="page-wrapper body_wrapper">
<?php include "include/header.php"; ?>

	<!-- Page Title -->
	<section class="page-title" style="background:linear-gradient(135deg, #1a1208 0%, #2d1a10 50%, #1a1208 100%); padding:80px 0;">
		<div class="auto-container">
			<h1 style="color:#ede4d3; font-family:'Lora', serif;">Contact</h1>
			<div class="bread-crumb-outer">
				<ul class="bread-crumb clearfix">
					<li><a href="./" style="color:#c8a96e;">Accueil</a></li>
					<li class="active" style="color:#ede4d3;">Contact</li>
				</ul>
			</div>
		</div>
	</section>

	<!-- Contact Section -->
	<section class="section contact-section">
		<div class="auto-container">
			<div class="row clearfix">
				<!-- Formulaire -->
				<div class="form-column col-md-6 col-sm-12 col-xs-12">
					<div class="sec-title">
						<h2>Écrivez-nous</h2>
					</div>
					<div class="default-form contact-form">
						<form method="post" action="php/sendemail.php" id="contact-form" novalidate="novalidate">
							<div class="row clearfix">
								<div class="col-md-6 col-sm-6 col-xs-12">
									<div class="form-group">
										<input type="text" name="username" placeholder="Prénom Nom" required="" aria-required="true">
									</div>
								</div>
								<div class="col-md-6 col-sm-6 col-xs-12">
									<div class="form-group">
										<input type="email" name="email" placeholder="Email" required="" aria-required="true">
									</div>
								</div>
								<div class="col-md-12 col-sm-12 col-xs-12">
									<div class="form-group">
										<select name="select">
											<option value="Lecteur / Lectrice">Lecteur / Lectrice</option>
											<option value="Demande de dédicace">Demande de dédicace</option>
											<option value="Partenariat / Médias">Partenariat / Médias</option>
											<option value="Invitation / Événement">Invitation / Événement</option>
											<option value="Autre">Autre</option>
										</select>
									</div>
								</div>
								<div class="col-md-12 col-sm-12 col-xs-12">
									<div class="form-group">
										<textarea name="message" placeholder="Votre message" required="" aria-required="true"></textarea>
									</div>
								</div>
								<div class="col-md-12 col-sm-12 col-xs-12">
									<div class="form-group">
										<label style="display:flex;align-items:flex-start;gap:10px;margin-top:10px;cursor:pointer;">
											<input type="checkbox" name="optin_contact" style="margin-top:2px;flex-shrink:0;" REQUIRED />
											<span>J'accepte que mes informations soient utilisées pour répondre à ma demande. Je peux retirer ce consentement à tout moment.</span>
										</label>
									</div>
								</div>
								<div class="form-group col-md-12 col-sm-12 col-xs-12">
									<button type="submit" class="theme-btn btn-style-one">Envoyer</button>
								</div>
							</div>
						</form>
					</div>
				</div>
				<!-- Infos -->
				<div class="info-column col-md-6 col-sm-12 col-xs-12">
					<div class="sec-title">
						<h2>Un message pour<br>Jenck Franer ?</h2>
					</div>
					<div class="text" style="margin-bottom:25px;">
						Lecteur enthousiaste, journaliste, organisateur d'événement ou simplement curieux — nous sommes toujours heureux d'échanger autour de nos livres et de notre univers. N'hésitez pas à nous écrire.
					</div>
					<ul class="contact-info">
						<li>
							<div class="icon-box"><span class="fa fa-instagram"></span></div>
							<a href="https://www.instagram.com/jenckfraner" target="_blank">Instagram : @jenckfraner</a>
						</li>
						<li>
							<div class="icon-box"><span class="fa fa-amazon"></span></div>
							<a href="https://www.amazon.fr/s?k=le+mendiant+d%27os&__mk_fr_FR=ÅMÅŽÕÑ&crid=1DAMGTUAJPHRW&sprefix=le+mendiant+d%27os%2Caps%2C251&ref=nb_sb_noss" target="_blank">Retrouvez-nous sur Amazon</a>
						</li>
					</ul>
					<div style="margin-top:30px; padding:20px 25px; background:#f5ede0; border-left:4px solid var(--text-primary); font-style:italic; font-family:'Lora', serif;">
						<p style="margin:0;">"Chaque message d'un lecteur est un cadeau inestimable pour un auteur."</p>
					</div>
				</div>
			</div>
			<p style="margin-top:30px; font-size:14px; color:#777;">
				<strong>Protection de vos données</strong><br />
				Les informations recueillies dans ce formulaire sont collectées par <strong>Jenck Franer</strong> afin de répondre à votre demande. Elles sont conservées <strong>3 ans</strong> à compter de notre dernier échange et ne sont transmises à aucun tiers.
				Conformément au RGPD, vous disposez d'un droit d'accès, de rectification et de suppression de vos données en utilisant ce formulaire de contact.
				En savoir plus : <a href="politique-de-confidentialite.php">Politique de confidentialité</a>.
			</p>
		</div>
	</section>

<?php include "include/footer.php"; ?>
</div>
<div class="scroll-to-top scroll-to-target" data-target="html">
	<span class="fa fa-angle-up"></span>
</div>
<script src="js/jquery.js"></script>
<script src="js/validation.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<script defer src="js/script.js"></script>
</body>
</html>
