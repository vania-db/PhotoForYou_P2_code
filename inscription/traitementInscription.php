<?php
declare(strict_types=1);
require_once __DIR__.'/../config/config.php'; require_once __DIR__.'/../config/connexion.php'; require_once __DIR__.'/../classes/UserManager.class.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);header('Allow: POST');exit('Méthode non autorisée.');}
$errors=[];
if(!Security::verifyCsrf($_POST['csrf_token']??null))$errors[]='Formulaire expiré. Rechargez la page.';
$role=(string)($_POST['role']??''); $prenom=Security::cleanString($_POST['prenom']??null); $nom=Security::cleanString($_POST['nom']??null);
$email=strtolower(Security::cleanString($_POST['email']??null)); $password=(string)($_POST['password']??''); $confirm=(string)($_POST['password_confirm']??'');
if(!in_array($role,['CLIENT','PHOTOGRAPHE'],true))$errors[]='Type de compte invalide.';
if(!Security::validPersonName($prenom))$errors[]='Prénom invalide : 2 à 35 caractères.';
if(!Security::validPersonName($nom))$errors[]='Nom invalide : 2 à 35 caractères.';
if(!Security::validEmail($email))$errors[]='Email invalide : 50 caractères maximum.';
if(!Security::validPassword($password))$errors[]='Mot de passe : 12 à 32 caractères, majuscule, minuscule, chiffre et caractère spécial.';
if($password!==$confirm)$errors[]='Les mots de passe ne sont pas identiques.';
$pseudo=null; $presentation=null; $photoPath=null;
if($role==='PHOTOGRAPHE'){
 $pseudo=Security::cleanString($_POST['pseudo']??null); $presentation=Security::cleanString($_POST['presentation']??null);
 if(!Security::validPseudo($pseudo))$errors[]='Pseudo invalide : 3 à 35 caractères.';
 if(mb_strlen($presentation)>1000)$errors[]='Présentation limitée à 1000 caractères.';
 if(isset($_FILES['photo_profil'])&&$_FILES['photo_profil']['error']!==UPLOAD_ERR_NO_FILE){
  $f=$_FILES['photo_profil'];
  if($f['error']!==UPLOAD_ERR_OK||$f['size']>2097152)$errors[]='Photo invalide ou supérieure à 2 Mo.';
  else{$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
   if(!$ext)$errors[]='Format accepté : JPG, PNG ou WEBP.';
   else{$dir=__DIR__.'/../uploads/profils/';if(!is_dir($dir))mkdir($dir,0755,true);$name=bin2hex(random_bytes(16)).'.'.$ext;
    if(move_uploaded_file($f['tmp_name'],$dir.$name))$photoPath='uploads/profils/'.$name;else $errors[]='Échec de l’enregistrement de la photo.';}
  }
 }
}
if($errors){http_response_code(422);$pageTitle='Erreur inscription';require __DIR__.'/../includes/header.php';echo '<section class="container py-5"><div class="alert alert-danger"><h1 class="h4">Inscription impossible</h1><ul>';foreach($errors as $err)echo '<li>'.e($err).'</li>';echo '</ul><a href="../inscription.php">Retour</a></div></section>';require __DIR__.'/../includes/footer.php';exit;}
try{
 $manager=new UserManager(getPDO());
 if($manager->emailExists($email))throw new RuntimeException('Cette adresse email est déjà utilisée.');
 if($role==='PHOTOGRAPHE'&&$manager->pseudoExists((string)$pseudo))throw new RuntimeException('Ce pseudo est déjà utilisé.');
 $id=$manager->register(['prenom'=>$prenom,'nom'=>$nom,'email'=>$email,'password'=>$password,'role'=>$role,'consentement_marketing'=>isset($_POST['consentement_marketing']),'pseudo'=>$pseudo,'photo_profil'=>$photoPath,'presentation'=>$presentation]);
 $pageTitle='Inscription réussie';require __DIR__.'/../includes/header.php';echo '<section class="container py-5"><div class="alert alert-success"><h1 class="h4">Inscription réussie !</h1><p>Votre compte a été créé.</p><a class="btn btn-primary" href="../login.php">Se connecter</a></div></section>';require __DIR__.'/../includes/footer.php';
}catch(RuntimeException $ex){http_response_code(409);$pageTitle='Inscription impossible';require __DIR__.'/../includes/header.php';echo '<section class="container py-5"><div class="alert alert-danger">'.e($ex->getMessage()).'</div><a href="../inscription.php">Retour</a></section>';require __DIR__.'/../includes/footer.php';
}catch(Throwable $ex){error_log('PhotoForYou registration failure: '.$ex->getMessage());http_response_code(500);$pageTitle='Erreur';require __DIR__.'/../includes/header.php';echo '<section class="container py-5"><div class="alert alert-danger">Une erreur technique est survenue.</div></section>';require __DIR__.'/../includes/footer.php';}
