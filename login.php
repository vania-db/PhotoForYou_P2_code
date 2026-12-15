<?php
declare(strict_types=1);
require_once __DIR__.'/config/config.php'; require_once __DIR__.'/config/connexion.php'; require_once __DIR__.'/classes/UserManager.class.php';
$errors=[];$email='';$question=Security::newHumanQuestion();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!Security::verifyCsrf($_POST['csrf_token']??null))$errors[]='Formulaire expiré.';
 if(!empty($_POST['website']??''))$errors[]='Requête refusée.';
 $email=strtolower(Security::cleanString($_POST['email']??null));$password=(string)($_POST['password']??'');
 $human=Security::verifyHuman($_POST['human_answer']??null);
 if(!Security::validEmail($email))$errors[]='Adresse email invalide.';
 if($password==='')$errors[]='Mot de passe obligatoire.';
 if(!$human)$errors[]='Vérification humaine incorrecte.';
 if(!$errors){try{$manager=new UserManager(getPDO());$data=$manager->authenticate($email,$password);
  if($data===null)$errors[]='Adresse email ou mot de passe incorrect.';
  else{session_regenerate_id(true);$_SESSION['user']=$data;redirect('index.php');}
 }catch(Throwable $ex){error_log('PhotoForYou login failure: '.$ex->getMessage());$errors[]='Connexion temporairement indisponible.';}}
 $question=Security::newHumanQuestion();
}
$pageTitle='Connexion';require __DIR__.'/includes/header.php'; ?>
<section class="container form-container py-5"><div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card border-0 shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-3">S'identifier</h1>
<?php if($errors):?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $err):?><li><?=e($err)?></li><?php endforeach;?></ul></div><?php endif;?>
<form method="post" action="login.php"><input type="hidden" name="csrf_token" value="<?=e(Security::csrfToken())?>">
<div class="visually-hidden" aria-hidden="true"><label for="website">Ne pas remplir</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
<div class="mb-3"><label class="form-label" for="email">Adresse électronique</label><input class="form-control" type="email" id="email" name="email" maxlength="50" required value="<?=e($email)?>" autocomplete="username"></div>
<div class="mb-3"><label class="form-label" for="password">Mot de passe</label><input class="form-control" type="password" id="password" name="password" required autocomplete="current-password"></div>
<div class="bg-light rounded p-3 mb-3"><label class="form-label" for="human_answer">Vérification humaine : combien font <?=e($question)?> ?</label><input class="form-control" type="number" id="human_answer" name="human_answer" required inputmode="numeric"><div class="form-text">Vérification pédagogique simple, à renforcer avant une mise en production.</div></div>
<button class="btn btn-primary w-100" type="submit">Se connecter</button></form>
<p class="mt-3 mb-0 text-center">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p></div></div></div></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
