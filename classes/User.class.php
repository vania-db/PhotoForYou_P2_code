<?php
declare(strict_types=1);
class User {
    public const ROLE_VISITEUR='VISITEUR', ROLE_CLIENT='CLIENT', ROLE_PHOTOGRAPHE='PHOTOGRAPHE', ROLE_ADMIN='ADMIN';
    private ?int $id_user=null;
    private string $prenom='Visiteur', $nom='', $email='', $role=self::ROLE_VISITEUR;
    private ?string $pseudo=null;
    public function __construct(array $data=[]) { $this->hydrate($data); }
    public function hydrate(array $data): void {
        foreach ($data as $key=>$value) {
            $method='set'.str_replace(' ','',ucwords(str_replace('_',' ',(string)$key)));
            if (method_exists($this,$method)) $this->$method($value);
        }
    }
    public function setIdUser(?int $v): void {$this->id_user=$v;}
    public function setPrenom(string $v): void {$this->prenom=$v;}
    public function setNom(string $v): void {$this->nom=$v;}
    public function setEmail(string $v): void {$this->email=$v;}
    public function setRole(string $v): void {$this->role=$v;}
    public function setPseudo(?string $v): void {$this->pseudo=$v;}
    public function getIdUser(): ?int {return $this->id_user;}
    public function getPrenom(): string {return $this->prenom;}
    public function getNom(): string {return $this->nom;}
    public function getEmail(): string {return $this->email;}
    public function getRole(): string {return $this->role;}
    public function getPseudo(): ?string {return $this->pseudo;}
    public function isVisiteur(): bool {return $this->role===self::ROLE_VISITEUR;}
    public function isClient(): bool {return $this->role===self::ROLE_CLIENT;}
    public function isPhotographe(): bool {return $this->role===self::ROLE_PHOTOGRAPHE;}
    public function isAdmin(): bool {return $this->role===self::ROLE_ADMIN;}
    public static function fromSession(): self {
        return isset($_SESSION['user']) && is_array($_SESSION['user'])
            ? new self($_SESSION['user']) : new self(['role'=>self::ROLE_VISITEUR]);
    }
    public function getMenu(): array {
        $base=['photos'=>[
            ['label'=>'Acheter','url'=>'index.php#catalogue'],
            ['label'=>'Les plus populaires','url'=>'index.php#populaires'],
            ['label'=>'Les nouveautés','url'=>'index.php#nouveautes']
        ],'tarifs'=>['label'=>'Tarifs','url'=>'index.php#tarifs']];
        if ($this->isVisiteur()) return $base;
        if ($this->isClient()) return $base+['account'=>[
            ['label'=>'Mon panier','url'=>'index.php#panier'],
            ['label'=>'Mes achats','url'=>'index.php#mes-achats'],
            ['label'=>'Mon compte','url'=>'index.php#mon-compte']]];
        if ($this->isPhotographe()) return $base+['account'=>[
            ['label'=>'Mon catalogue','url'=>'index.php#catalogue'],
            ['label'=>'Mes ventes','url'=>'index.php#mes-ventes'],
            ['label'=>'Mon profil','url'=>'index.php#mon-profil']]];
        return $base+['account'=>[
            ['label'=>'Administration','url'=>'index.php#administration'],
            ['label'=>'Utilisateurs','url'=>'index.php#administration-utilisateurs'],
            ['label'=>'Photographies','url'=>'index.php#administration-photos']]];
    }
}
