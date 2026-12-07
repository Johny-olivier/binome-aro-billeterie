<?php
namespace app\models;

class ProductModel{

    private $db;

    public function __construct($db){
        $this->db=$db;
    }


    public function getProduit(){
        $stmt = $this->db->query("SELECT * FROM produit LIMIT 1");
        return $stmt->fetch();
    }
}