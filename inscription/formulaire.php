<?php require __DIR__.'/../includes/header.php'; ?>
<section class="container form-container py-5"><div class="bg-light p-4 rounded-top"><h1 class="display-6">Inscription <?= $role==='CLIENT'?'Client':'Photographe' ?></h1><p>Les champs marqués * sont obligatoires.</p></div>
<form class="card card-body border-0 shadow-sm p-4 needs-validation" method="post" action="traitementInscription.php" enctype="multipart/form-data" novalidate>
<input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>"><input type="hidden" name="role" value="<?= e($role) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label" for="prenom">Prénom *</label><input class="form-control" id="prenom" name="prenom" required minlength="2" maxlength="35" pattern="[A-Za-zÀ-ÿ][A-Za-zÀ-ÿ '\\-]{1,34}" autocomplete="given-name"><div class="invalid-feedback">2 à 35 caractères : lettres, espaces, apostrophes ou tirets.</div></div>
<div class="col-md-6"><label class="form-label" for="nom">Nom *</label><input class="form-control" id="nom" name="nom" required minlength="2" maxlength="35" pattern="[A-Za-zÀ-ÿ][A-Za-zÀ-ÿ '\\-]{1,34}" autocomplete="family-name"><div class="invalid-feedback">2 à 35 caractères : lettres, espaces, apostrophes ou tirets.</div></div>
<div class="col-12"><label class="form-label" for="email">Adresse électronique *</label><input class="form-control" type="email" id="email" name="email" required maxlength="50" autocomplete="email"><div class="form-text">Nous ne partagerons pas votre email.</div><div class="invalid-feedback">Adresse email invalide (50 caractères maximum).</div></div>
<?php if($role==='PHOTOGRAPHE'): ?>
<div class="col-12"><label class="form-label" for="pseudo">Pseudo *</label><input class="form-control" id="pseudo" name="pseudo" required minlength="3" maxlength="35" pattern="[A-Za-zÀ-ÿ0-9_. '\\-]{3,35}"><div class="invalid-feedback">3 à 35 caractères autorisés.</div></div>
<div class="col-md-6"><label class="form-label" for="photo_profil">Photo de profil (facultative)</label><input class="form-control" type="file" id="photo_profil" name="photo_profil" accept="image/jpeg,image/png,image/webp"><div class="form-text">JPG, PNG ou WEBP, 2 Mo maximum.</div></div>
<div class="col-md-6"><label class="form-label" for="presentation">Présentation (facultative)</label><textarea class="form-control" id="presentation" name="presentation" rows="3" maxlength="1000"></textarea><div class="form-text">1000 caractères maximum.</div></div>
<?php endif; ?>
<div class="col-md-6"><label class="form-label" for="password">Votre mot de passe *</label><input class="form-control" type="password" id="password" name="password" required minlength="12" maxlength="32" autocomplete="new-password"><div class="form-text">12 à 32 caractères : majuscule, minuscule, chiffre et caractère spécial.</div><div class="invalid-feedback">Mot de passe non conforme.</div></div>
<div class="col-md-6"><label class="form-label" for="password_confirm">Confirmation du mot de passe *</label><input class="form-control" type="password" id="password_confirm" name="password_confirm" required minlength="12" maxlength="32" autocomplete="new-password"><div class="invalid-feedback">Les mots de passe doivent être identiques.</div></div>
<div class="col-12 form-check ms-2"><input class="form-check-input" type="checkbox" id="consentement_marketing" name="consentement_marketing" value="1"><label class="form-check-label" for="consentement_marketing">Oui, je veux recevoir des sources d'inspiration visuelles, des offres spéciales et autres communications par e-mail.</label></div>
<div class="col-12"><button class="btn btn-primary" type="submit">Envoyer</button> <a class="btn btn-outline-secondary" href="../index.php">Annuler</a></div></div></form></section>
<script>
document.querySelectorAll('.needs-validation').forEach(form=>form.addEventListener('submit',event=>{
 const p=form.querySelector('#password'), c=form.querySelector('#password_confirm');
 if(p&&c)c.setCustomValidity(p.value===c.value?'':'Les mots de passe ne correspondent pas.');
 if(!form.checkValidity()){event.preventDefault();event.stopPropagation();}
 form.classList.add('was-validated');
}));
</script>
<?php require __DIR__.'/../includes/footer.php'; ?>
