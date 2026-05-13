<?php

require_once("./src/Models/Models.php");


class AccueilController{

    private Models $models;

    public function __construct(Db $db){
    
        $this->models = new Models($db);
    }

    public function afficherCustomer(){
        return $this->models->afficherCustomers();
    }

    public function afficherProduit(){
        return $this->models->afficherProduit();
    }

    public function afficherShippingZones(){
        return $this->models->afficherShippingZones();
    }

    public function afficherPromotions(){
        return $this->models->afficherPromotions();
    }

    public function afficherCommandes(){
        return $this->models->afficherCommandes();
    }
}