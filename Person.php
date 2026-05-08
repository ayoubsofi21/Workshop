<?php 
    class Person{
        public function __construct(public string $nom,public string $age){}
        public function getInfo(){
            echo'hello my name is '.$this->nom." and I'm ".$this->age ."years old";
        }
    }
    // $person1=new Person('ayoub',21);
    // $person1->getInfo();

    class Produit{
        public function __construct(public string $name,public int $prix){}
        public function Display_produit(){
            echo 'nom de produit '.$this->name." and prix ".$this->prix;
        }
        public function CalculerTVA(){
            echo 'prix avec TVA '.$this->prix*(1+20/100);
        }

    }
    $produit1=new Produit('banana',10);
    $produit1->Display_produit();
    $produit1->CalculerTVA();
?>