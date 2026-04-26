<?php

interface Authentifiable {
    public function seConnecter();
}

interface Affichable {
    public function afficher();
}

class Personne {
    private $id;
    private $nom;
    private $email;

    public function __construct($id, $nom, $email) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
    }

    public function afficherInfos() {
        echo "ID : $this->id <br>";
        echo "Nom : $this->nom <br>";
        echo "Email : $this->email <br>";
    }
}

abstract class Utilisateur extends Personne implements Authentifiable, Affichable {
    
    protected $login;
    protected $motDePasse;

    public static $nombreUtilisateurs = 0;

    public function __construct($id, $nom, $email, $login, $motDePasse) {
        parent::__construct($id, $nom, $email);
        $this->login = $login;
        $this->motDePasse = $motDePasse;

        self::$nombreUtilisateurs++;
    }

    public function seConnecter() {
        echo $this->login . " est connecté.<br>";
    }

    public static function afficherNombre() {
        echo "Nombre utilisateurs : " . self::$nombreUtilisateurs . "<br>";
    }

    abstract public function afficherRole();
}

class Client extends Utilisateur {

    private $typeClient;

    const TAUX_SIMPLE = 0.05;
    const TAUX_PREMIUM = 0.15;

    public function __construct($id, $nom, $email, $login, $motDePasse, $typeClient) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->typeClient = $typeClient;
    }

    public function calculerReduction($montant) {
        if ($this->typeClient == "premium") {
            return $montant * self::TAUX_PREMIUM;
        } else {
            return $montant * self::TAUX_SIMPLE;
        }
    }

    public function afficherInfos() {
        parent::afficherInfos();
        echo "Type client : $this->typeClient <br>";
    }

    public function afficherRole() {
        echo "Rôle : Client <br>";
    }

    public function afficher() {
        $this->afficherInfos();
        $this->afficherRole();
        echo "<br>";
    }
}

class Employe extends Utilisateur {

    private $salaire;

    public function __construct($id, $nom, $email, $login, $motDePasse, $salaire) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->salaire = $salaire;
    }

    public function calculerSalaireAnnuel() {
        return $this->salaire * 12;
    }

    public function afficherRole() {
        echo "Rôle : Employé <br>";
    }

    public function afficher() {
        $this->afficherInfos();
        $this->afficherRole();
        echo "Salaire : $this->salaire <br><br>";
    }
}

class Administrateur extends Utilisateur {

    public function supprimerUtilisateur($nom) {
        echo "Utilisateur $nom supprimé.<br>";
    }

    public function afficherRole() {
        echo "Rôle : Administrateur <br>";
    }

    public function afficher() {
        $this->afficherInfos();
        $this->afficherRole();
        echo "<br>";
    }
}

function afficherUtilisateur(Affichable $u) {
    $u->afficher();
}

// $p1 = new Personne(1,"Rolf Zinsou", "rolfzinsou10@gmail.com");
// $p1 -> afficher();


$c1 = new Client(1, "Ousmane Camara", "ousmane@mail.com", "ousking", "1234", "premium");
$e1 = new Employe(2, "Daniel Yeboha", "darko@mail.com", "darko", "5678", 250000);
$a1 = new Administrateur(3, "Rolf Zinsou", "rolfzinsou10@mail.com", "admin", "9999");

$c1->afficher();
$e1->afficher();
$a1->afficher();


$c1->seConnecter();
$e1->seConnecter();
$a1->seConnecter();

echo "<br>";

echo "Réduction client : " . $c1->calculerReduction(1000) . "<br>";

echo "Salaire annuel employé : " . $e1->calculerSalaireAnnuel() . "<br><br>";

afficherUtilisateur($c1);
afficherUtilisateur($e1);
afficherUtilisateur($a1);