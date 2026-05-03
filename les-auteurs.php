<?php
$titre = "auteurs";
include "include/functions.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<title>Les Auteurs – Jenck Franer</title>
	<link href="css/bootstrap.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500&family=Lora:ital,wght@0,400;0,700;1,400;1,700&family=Roboto+Slab:wght@400;700&display=swap" rel="stylesheet">
	<link href="css/font-awesome.css" rel="stylesheet">
	<link href="css/icomoon.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
	<meta name="description" content="Découvrez les deux auteurs qui se cachent derrière le nom de plume Jenck Franer : une poète lauréate du concours George Sand et un ingénieur passionné d'histoire."/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
	<link rel="icon" type="image/png" href="favicon.ico">
</head>
<body class="home">
<div class="page-wrapper body_wrapper">
<?php include "include/header.php"; ?>

	<!-- Page Title -->
	<section class="page-title jf-authors-title" style="background:#1a1208; padding:80px 0; overflow:hidden;">
		<div class="jf-title-pattern" aria-hidden="true" style="position:absolute; inset:0; background-image:url('./images/fondmotif.png'); background-repeat:repeat; background-position:center; background-size:520px 520px; opacity:1; filter:brightness(1.35) contrast(1.12); z-index:0; pointer-events:none;"></div>
		<div class="jf-title-gradient" aria-hidden="true" style="position:absolute; inset:0; background:linear-gradient(90deg, rgba(0,0,0,0.78) 0%, rgba(0,0,0,0) 50%, rgba(0,0,0,0.78) 100%), radial-gradient(circle at center, rgba(255,244,220,0.22) 0%, rgba(255,244,220,0.04) 38%, rgba(0,0,0,0.12) 76%); z-index:1;"></div>
		<div class="auto-container" style="position:relative; z-index:2;">
			<h1 style="color:#ede4d3; font-family:'Lora', serif;">Les Auteurs</h1>
			<div class="bread-crumb-outer">
				<ul class="bread-crumb clearfix">
					<li><a href="./" style="color:#c8a96e;">Accueil</a></li>
					<li class="active" style="color:#ede4d3;">Les Auteurs</li>
				</ul>
			</div>
		</div>
	</section>

	<!-- Présentation du duo -->
	<section class="section">
		<div class="auto-container">
			<div class="sec-title centered">
				<h2>Jenck Franer, un nom de plume, deux plumes</h2>
			</div>
			<div class="row">
				<div class="col-md-8 col-md-offset-2 col-xs-12 text-center">
					<p style="font-size:18px; line-height:30px; font-family:'Lora', serif; color:#4a3728;">Jenck Franer est le pseudonyme littéraire d'un couple d'auteurs mariés. Amateurs de littérature, collectionneurs de vieux livres et chroniqueurs sur Babelio et Amazon, ils ont créé ensemble un univers romanesque qui mêle leurs passions et leurs sensibilités complémentaires.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Elle -->
	<section class="section bg-lightgrey">
		<div class="auto-container">
			<div class="row clearfix">
				<div class="col-md-5 col-sm-12 col-xs-12">
					<div style="background:var(--bg-primary); padding:50px 40px; text-align:center;">
						<div style="width:90px; height:90px; background:var(--text-primary); border-radius:50%; margin:0 auto 25px; display:flex; align-items:center; justify-content:center;">
							<i class="fa fa-pencil" style="font-size:38px; color:#ede4d3;"></i>
						</div>
						<h3 style="color:#ede4d3; font-family:'Lora', serif; font-style:italic; font-size:26px;">La Poète</h3>
						<div style="width:50px; height:3px; background:var(--accent-secondary); margin:15px auto;"></div>
						<p style="color:#c8c0b0; font-style:italic; font-family:'Lora', serif;">"L'encre est ma façon de voir le monde"</p>
					</div>
				</div>
				<div class="col-md-7 col-sm-12 col-xs-12">
					<h2 style="font-family:'Lora', serif; color:var(--text-secondary);">La Moitié Poète</h2>
					<div style="width:60px; height:3px; background:var(--text-primary); margin:10px 0 25px;"></div>
					<p style="font-size:16px; line-height:27px; margin-bottom:15px;">Poète et nouvelliste, elle a grandi en Afrique, terre qui a profondément marqué sa sensibilité et son regard sur le monde. Passionnée d'ésotérisme et de symbolisme, elle introduit dans l'écriture du duo une dimension mystique et poétique qui donne toute sa profondeur à leur univers.</p>
					<p style="font-size:16px; line-height:27px; margin-bottom:20px;">Elle est <strong>lauréate du concours George Sand 2020</strong> pour l'une de ses nouvelles, et a publié une œuvre aux prestigieuses <strong>Éditions L'Harmattan</strong>.</p>
					<div class="row row-df">
						<div class="col-md-6 col-xs-12">
							<div class="feature-item">
								<div class="icon-box"><i class="fa fa-trophy"></i></div>
								<h5>Concours George Sand 2020</h5>
								<p>Lauréate de ce concours littéraire de renom.</p>
							</div>
						</div>
						<div class="col-md-6 col-xs-12">
							<div class="feature-item">
								<div class="icon-box"><i class="fa fa-book"></i></div>
								<h5>Publiée à L'Harmattan</h5>
								<p>Reconnue par l'une des grandes maisons de l'édition française.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Lui -->
	<section class="section">
		<div class="auto-container">
			<div class="row clearfix">
				<div class="col-md-7 col-sm-12 col-xs-12">
					<h2 style="font-family:'Lora', serif; color:var(--text-secondary);">La Moitié Ingénieur</h2>
					<div style="width:60px; height:3px; background:var(--text-primary); margin:10px 0 25px;"></div>
					<p style="font-size:16px; line-height:27px; margin-bottom:15px;">Ingénieur de formation, il apporte à leur collaboration sa rigueur, son esprit analytique et sa passion pour l'histoire. Féru de faits historiques et amateur passionné de jeux de rôle, il est l'architecte des intrigues, des systèmes de magie et des mécanismes narratifs de leurs romans.</p>
					<p style="font-size:16px; line-height:27px; margin-bottom:20px;">Guitariste à ses heures, il nourrit son imaginaire de récits d'aventures et de mondes fantastiques, apportant au duo une vision structurée et cohérente de leurs univers.</p>
					<div class="row row-df">
						<div class="col-md-6 col-xs-12">
							<div class="feature-item">
								<div class="icon-box"><i class="fa fa-history"></i></div>
								<h5>Passionné d'histoire</h5>
								<p>L'Histoire comme toile de fond authentique de leurs récits.</p>
							</div>
						</div>
						<div class="col-md-6 col-xs-12">
							<div class="feature-item">
								<div class="icon-box"><i class="fa fa-gamepad"></i></div>
								<h5>Amateur de jeux de rôle</h5>
								<p>La création de mondes complexes et cohérents, une seconde nature.</p>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-5 col-sm-12 col-xs-12">
					<div style="background:var(--bg-primary); padding:50px 40px; text-align:center;">
						<div style="width:90px; height:90px; background:var(--text-primary); border-radius:50%; margin:0 auto 25px; display:flex; align-items:center; justify-content:center;">
							<i class="fa fa-cogs" style="font-size:38px; color:#ede4d3;"></i>
						</div>
						<h3 style="color:#ede4d3; font-family:'Lora', serif; font-style:italic; font-size:26px;">L'Ingénieur</h3>
						<div style="width:50px; height:3px; background:var(--accent-secondary); margin:15px auto;"></div>
						<p style="color:#c8c0b0; font-style:italic; font-family:'Lora', serif;">"L'histoire est ma matière première, l'imagination mon outil"</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Ensemble -->
	<section class="section jf-saga-section">
		<div class="auto-container">
			<div class="sec-title centered">
				<h2 style="color:var(--accent-primary);">Ensemble, Jenck Franer</h2>
			</div>
			<div class="row" style="align-items:center; display:flex; flex-wrap:wrap;">
				<div class="col-md-4 col-sm-12 col-xs-12" style="margin-bottom:30px;">
					<img src="images/483937987_10227641440609773_3756318821866759026_n.jpg" alt="Jenck Franer – Portrait" class="jf-author-portrait">
				</div>
				<div class="col-md-8 col-sm-12 col-xs-12" style="padding-left:40px;">
					<div style="margin-bottom:20px;">
						<span class="jf-prix-badge"><i class="fa fa-trophy"></i>&nbsp; Finalistes Prix Jacques Sadoul</span>
					</div>
					<p style="color:#c8c0b0; font-size:17px; line-height:28px; margin-bottom:20px;">Amateurs de littérature depuis toujours, collectionneurs de vieux livres et chroniqueurs littéraires actifs, ils publient régulièrement leurs chroniques et critiques sur Amazon et Babelio. Discrets, ils sont principalement présents sur Instagram où ils partagent leur actualité littéraire.</p>
					<p style="color:#c8c0b0; font-size:17px; line-height:28px; margin-bottom:30px;">Leur univers est nourri par Dumas, Lovecraft, Tolkien, Rowling, Stevenson, Conan Doyle et Fenimore Cooper — une constellation d'influences qui transparaît dans chaque page de leur Saga du Mendiant d'Os.</p>
					<a href="la-saga.php" class="theme-btn btn-style-two" style="margin-right:15px;">Découvrir la Saga</a>
					<a href="contact.php" class="theme-btn btn-style-two">Nous contacter</a>
				</div>
			</div>
		</div>
	</section>

<?php include "include/footer.php"; ?>
</div>
<div class="scroll-to-top scroll-to-target" data-target="html">
	<span class="fa fa-angle-up"></span>
</div>
<script src="js/jquery.js"></script>
<script defer src="js/jquery.appear.js"></script>
<script defer src="js/script.js"></script>
</body>
</html>
