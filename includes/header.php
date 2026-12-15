<?php
declare(strict_types=1);
$user=User::fromSession(); $menu=$user->getMenu(); $pageTitle=$pageTitle??'Accueil';
$baseUrl=str_contains($_SERVER['SCRIPT_NAME']??'','/inscription/')?'../':'';
?>
<!doctype html><html lang="fr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | PhotoForYou</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= $baseUrl ?>assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top"><div class="container">
<a class="navbar-brand fw-bold" href="<?= $baseUrl ?>index.php">PhotoForYou</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPhoto" aria-controls="navPhoto" aria-expanded="false" aria-label="Ouvrir le menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="navPhoto"><ul class="navbar-nav me-auto">
<li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Photos</a><ul class="dropdown-menu">
<?php foreach($menu['photos'] as $item): ?><li><a class="dropdown-item" href="<?= $baseUrl.e($item['url']) ?>"><?= e($item['label']) ?></a></li><?php endforeach; ?>
</ul></li><li class="nav-item"><a class="nav-link" href="<?= $baseUrl ?>index.php#tarifs">Tarifs</a></li>
<?php foreach(($menu['account']??[]) as $item): ?><li class="nav-item"><a class="nav-link" href="<?= $baseUrl.e($item['url']) ?>"><?= e($item['label']) ?></a></li><?php endforeach; ?>
</ul><div class="d-flex align-items-center gap-2 py-2 py-lg-0">
<?php if($user->isVisiteur()): ?><a class="btn btn-outline-light btn-sm" href="<?= $baseUrl ?>inscription.php">S'inscrire</a><a class="btn btn-primary btn-sm" href="<?= $baseUrl ?>login.php">S'identifier</a>
<?php else: ?><span class="navbar-text small"><?= e($user->getPrenom()) ?> · <?= e($user->getRole()) ?></span><form action="<?= $baseUrl ?>logout.php" method="post" class="m-0"><input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>"><button class="btn btn-outline-light btn-sm">Déconnexion</button></form><?php endif; ?>
</div></div></div></nav><main>
