<?php
require_once 'Connexion.php';
class Client
{
	private $name;
	private $email;
	private $phone;
	private $adresse;
	private $pdo=null;
	private $result=null;
	public function __construct($name, $email, $phone, $adresse)
	{
		$this->name = $name;
		$this->email = $email;
		$this->phone = $phone;
		$this->adresse = $adresse;
		$connexion= new Connexion();
		$this->pdo = $connexion->connect();
		$sql="INSERT INTO clients (Nom, Email, Number, Adresse) VALUES (:nom,:email,:num,:adresse)";
		$stmt=$this->pdo->prepare($sql);
		$stmt->execute(["nom"=> $this->name,"email"=>$this->email,"num"=>$this->phone,"adresse"=>$this->adresse]);

	}
	public function get_client(){
		$sql= "SELECT * FROM clients";
		$stmt=$this->pdo->prepare($sql);
		$stmt->execute();
		return $this->result = $stmt->fetchALL(PDO::FETCH_ASSOC);
	}
	public function setPhone($phone)
	{
		$this->phone = $phone;
	}
	public function setAdressee($adresse){
		$this->adresse = $adresse;

	}
	public function getInfo()
	{
		return [
			"name" => $this->name,
			"email" => $this->email,
			
		];
	}
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>

<body>

</body>

</html>