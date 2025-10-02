<?php
require_once 'Connexion.php';
class Plat
{
	private $name;
	private $price;
	private $categorie;
    private $description;
	private $pdo=null;
	
	public function __construct($plat, $price)
	{
		//echo ('isdohsduinhdui');
		$this->name = $plat;
		$this->price = $price;
		$connexion=new Connexion();
		$this->pdo=$connexion->connect();
		$sql = "INSERT INTO plat (Nom, Price) VALUES (:nom,:price)";
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute(["nom"=> $plat,"price"=> $price]);
	}
	public function getPlat(){
		$sql= "SELECT * FROM plat";
		$stmt=$this->pdo->prepare($sql);
		$stmt->execute();
		return $result_plat = $stmt->fetchALL(PDO::FETCH_ASSOC);
	}
	public function setCategorie($categorie)
	{
		$this->categorie = $categorie;
	}
	public function get_price(){
		return $this->price;
	}
	public function getInfo()
	{
		return [
			"name" => $this->name,
			"price" => $this->price,
			
		];
	}
}
?>


