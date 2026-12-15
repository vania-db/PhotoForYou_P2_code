<?php
declare(strict_types=1);
require_once __DIR__.'/config/config.php'; $pageTitle='Inscription'; require __DIR__.'/includes/header.php'; ?>
<section class="container form-container py-5"><div class="bg-light p-4 p-md-5 rounded-top"><h1 class="display-6">Inscription</h1><p class="lead">Merci de remplir ce formulaire d'inscription.</p><hr><p>Vous ferez bientôt partie de nos membres. Vous avez fait le bon choix ;-)</p></div>
<div class="card card-body border-0 shadow-sm p-4"><p>Choisissez votre type de compte :</p><div class="d-flex gap-2 flex-wrap"><a class="btn btn-info text-white" href="inscription/inscriptionClient.php">Client</a><a class="btn btn-info text-white" href="inscription/inscriptionPhotographe.php">Photographe</a></div></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
