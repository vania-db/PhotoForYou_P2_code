<?php
declare(strict_types=1);
require_once __DIR__.'/config/config.php'; $pageTitle='Accueil'; require __DIR__.'/includes/header.php';
?>
<section class="brand-intro text-center py-4"><div class="logo-symbol mx-auto mb-2">PF</div><h1 class="h2 mb-1">PhotoForYou</h1><p>Des pros au service des professionnels de la communication.</p></section>
<section class="container home-width mb-5"><div id="hero" class="carousel slide" data-bs-ride="carousel"><div class="carousel-inner">
<div class="carousel-item active"><div class="hero-slide hero-one"><div class="hero-copy"><h2>Des images qui vous démarquent</h2><p>Découvrez notre sélection de photographies.</p></div></div></div>
<div class="carousel-item"><div class="hero-slide hero-two"><div class="hero-copy"><h2>Le regard des photographes</h2><p>Des créations originales pour vos projets.</p></div></div></div>
<div class="carousel-item"><div class="hero-slide hero-three"><div class="hero-copy"><h2>Chaque instant compte</h2><p>Explorez notre catalogue.</p></div></div></div></div>
<button class="carousel-control-prev" type="button" data-bs-target="#hero" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Précédent</span></button><button class="carousel-control-next" type="button" data-bs-target="#hero" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Suivant</span></button></div>
<div class="signup-banner text-center p-4 p-md-5"><h2 class="h5">Moins de temps à chercher. Plus de résultats.</h2><p>Découvrez les images qui vous aideront à vous démarquer.</p><a class="btn btn-primary" href="<?= User::fromSession()->isVisiteur()?'inscription.php':'#catalogue' ?>">Inscrivez-vous !</a></div></section>
<section class="container home-width mb-5" id="catalogue"><div class="row g-3">
<div class="col-md-4" id="populaires"><article class="category category-landscape"><h2>Paysages</h2><p>Une collection de photographies naturelles et inspirantes.</p><a href="login.php" class="btn btn-sm btn-light">Je veux voir...</a><small>Dernière mise à jour : récemment</small></article></div>
<div class="col-md-4" id="nouveautes"><article class="category category-portrait"><h2>Portraits</h2><p>Toutes les expressions, tous les visages et sourires.</p><a href="login.php" class="btn btn-sm btn-light">Je veux voir...</a><small>Découvrez les nouveautés</small></article></div>
<div class="col-md-4"><article class="category category-events"><h2>Événements</h2><p>Des instants à partager, des souvenirs à conserver.</p><a href="login.php" class="btn btn-sm btn-light">Je veux voir...</a><small>Collection événementielle</small></article></div></div></section>
<section class="container home-width py-3" id="tarifs"><div class="text-center mb-4"><h2>Tarifs</h2><p class="text-secondary">Une tarification flexible.</p></div><div class="row g-3">
<div class="col-md-4"><div class="price-card"><h3>Essai</h3><p class="price">0 € <small>/ mois</small></p><p>5 photos offertes<br>Usage privé</p><a href="inscription.php" class="btn btn-outline-primary btn-sm">Faire un essai</a></div></div>
<div class="col-md-4"><div class="price-card"><h3>Formule Découverte</h3><p class="price">9 € <small>/ mois</small></p><p>20 crédits<br>20 % de remise sur les photos</p><a href="inscription.php" class="btn btn-outline-primary btn-sm">Acheter</a></div></div>
<div class="col-md-4"><div class="price-card"><h3>Formule pro</h3><p class="price">19 € <small>/ mois</small></p><p>60 crédits<br>30 % de remise sur les photos</p><a href="inscription.php" class="btn btn-outline-primary btn-sm">Acheter</a></div></div></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
