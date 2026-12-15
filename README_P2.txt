PHOTO FOR YOU - FICHIERS PARTIE 2

- Copier les fichiers dans le dossier PhotoForYou existant (faire une sauvegarde avant remplacement).
- Vérifier que la base photoforyou contient users et photographes.
- Adapter config/connexion.php (utilisateur et mot de passe MySQL).
- Vérifier l'extension PHP fileinfo pour contrôler les images.
- Ouvrir http://localhost/PhotoForYou/

Règles : prénom/nom 2-35 caractères ; email valide <=50 ; mot de passe 12-32 avec majuscule, minuscule, chiffre et caractère spécial ; pseudo photographe 3-35 et unique. Photo facultative (JPG/PNG/WEBP, 2 Mo max), présentation facultative (1000 caractères max).

La connexion utilise password_verify(), les sessions et une question arithmétique avec champ honeypot. Cette vérification humaine est pédagogique et ne remplace pas un CAPTCHA spécialisé.

Les liens du menu représentent les droits/espaces prévus, mais chaque future page privée devra aussi vérifier le rôle côté serveur. Les comptes ADMIN ne peuvent pas être créés par l'inscription publique. Les images d'accueil chargées depuis Unsplash nécessitent Internet.

PROTECTION DES PAGES PRIVEES :
Au début d'une page réservée à un rôle, après config/config.php :
    requireRoles(['CLIENT']);
ou :
    requireRoles(['PHOTOGRAPHE']);
ou :
    requireRoles(['ADMIN']);
Pour une page accessible à plusieurs rôles :
    requireRoles(['CLIENT', 'ADMIN']);
Le menu dynamique ne suffit pas à protéger une page : le contrôle serveur est obligatoire.
