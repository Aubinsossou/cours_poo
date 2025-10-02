<?php
class Commande
{
	//private $id;

	private $status;
	private $client;
	private $plat_commander;
	private $prixTT=0;

	

	public function __construct($client,$plat_commander, $status="En cours")
	{
		$this->client = $client;
		$this->plat_commander = $plat_commander;
		$this->status = $status;
		$this->calculTT();
	}
	public function calculTT(){
		//echo "dhusduihsuidhd";
		foreach($this->plat_commander as $plat){
			
			 $this->prixTT += $plat->getInfo()["total"];
		} 
	}
	public function getInfo()
	{
		return [
			"client"=>$this->client,
			"plat_commander"=>$this->plat_commander->getInfo(),	
			"statut"=>$this->status, 
			"prix_total"=> $this->prixTT,
			"toto"=> "toto",
		];
	}
}
?>

