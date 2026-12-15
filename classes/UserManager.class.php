<?php
declare(strict_types=1);
require_once __DIR__.'/../config/connexion.php';
require_once __DIR__.'/User.class.php';
require_once __DIR__.'/Security.class.php';
class UserManager {
    public function __construct(private PDO $db) {}
    public function emailExists(string $email): bool {
        $q=$this->db->prepare('SELECT COUNT(*) FROM users WHERE email=:email');
        $q->execute(['email'=>$email]); return (int)$q->fetchColumn()>0;
    }
    public function pseudoExists(string $pseudo): bool {
        $q=$this->db->prepare('SELECT COUNT(*) FROM photographes WHERE pseudo=:pseudo');
        $q->execute(['pseudo'=>$pseudo]); return (int)$q->fetchColumn()>0;
    }
    public function register(array $d): int {
        $this->db->beginTransaction();
        try {
            $q=$this->db->prepare('INSERT INTO users (prenom,nom,email,password_hash,role,consentement_marketing) VALUES (:prenom,:nom,:email,:hash,:role,:consent)');
            $q->execute(['prenom'=>$d['prenom'],'nom'=>$d['nom'],'email'=>$d['email'],'hash'=>password_hash($d['password'],PASSWORD_DEFAULT),'role'=>$d['role'],'consent'=>$d['consentement_marketing']?1:0]);
            $id=(int)$this->db->lastInsertId();
            if ($d['role']===User::ROLE_PHOTOGRAPHE) {
                $q=$this->db->prepare('INSERT INTO photographes (id_user,pseudo,photo_profil,presentation) VALUES (:id,:pseudo,:photo,:presentation)');
                $q->execute(['id'=>$id,'pseudo'=>$d['pseudo'],'photo'=>$d['photo_profil'],'presentation'=>$d['presentation']]);
            }
            $this->db->commit(); return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
    public function authenticate(string $email,string $password): ?array {
        $q=$this->db->prepare('SELECT id_user,prenom,nom,email,password_hash,role FROM users WHERE email=:email LIMIT 1');
        $q->execute(['email'=>$email]); $u=$q->fetch();
        if (!$u || !password_verify($password,$u['password_hash'])) return null;
        unset($u['password_hash']); return $u;
    }
}
