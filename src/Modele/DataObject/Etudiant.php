<?php
namespace App\Jicursum\Modele\DataObject;

class Etudiant extends Utilisateur{

    private string $login;
    private string $mdp;
    private int $num;
    private string $nom;
    private string $prenom;
    private string $mail;

    public function getMdp(): string
    {
        return $this->mdp;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getNum(): string
    {
        return $this->num;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getMail(): string
    {
        return $this->mail;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }

    public function setMdp(string $mdp): void
    {
        $this->mdp = $mdp;
    }

    public function setNum(string $num): void
    {
        $this->num = $num;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setMail(string $mail): void
    {
        $this->mail = $mail;
    }

    public function __construct(
        string $login,
        string $mdp,
        int $num,
        string $nom,
        string $prenom,
        string $mail
    )
    {
        $this->login = $login;
        $this->mdp = $mdp;
        $this->num = $num;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->mail = $mail;
    }
}
