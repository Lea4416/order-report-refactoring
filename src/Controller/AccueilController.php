<?php

require_once("./src/Models/Commandes.php");
require_once("./src/Models/Customers.php");
require_once("./src/Models/Produits.php");
require_once("./src/Models/Promotions.php");
require_once("./src/Models/ShippingZone.php");


class AccueilController{

    public Commandes $commandes;
    public Customers $customers;
    public Produits $produits;
    public Promotions $promotions;
    public ShippingZone $shippingZone;



    public function __construct(Db $db){
    
        $this->commandes = new Commandes($db);
        $this->customers = new Customers($db);
        $this->produits = new Produits($db);
        $this->promotions = new Promotions($db);
        $this->shippingZone = new ShippingZone($db);
    }

    public function afficherCustomer(){
        return $this->customers->afficher();
    }

    public function afficherProduit(){
        return $this->produits->afficher();
    }

    public function afficherShippingZones(){
        return $this->shippingZone->afficher();
    }

    public function afficherPromotions(){
        return $this->promotions->afficher();
    }

    public function afficherCommandes(){
        return $this->commandes->afficher();
    }

    public function afficherGroupementParClient(){
        return $this->customers->groupementClient();
    }

}