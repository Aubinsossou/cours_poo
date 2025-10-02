<?php
    class Connexion{
       public function connect(){
       try{
         $pdo=new PDO("mysql:host=localhost;dbname=restaurant","admin","admin");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //echo ("reussi");
        return $pdo;
       }
       catch(PDOException $e){
        echo "echouer";
        echo $e->getMessage();
        
       }
       
    }
    }
?>