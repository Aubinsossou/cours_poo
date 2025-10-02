<?php
class Commande_plat 
{	
	
	private $plat;
	private $quantite;
	private $total;
	function __construct($plat, $quantite)
	{
		$this->plat = $plat;
		$this->quantite = $quantite;
		//$this->total = $quantite * $this->plat->getInfo()["price"];
		
	}
	
	function getInfo(){
		return [
		
			"plat"=>$this->plat,
			"quantite"=> $this->quantite,
			"total"=> $this->total,
			
			//"toto"=> "toto",

			
		];
	}
}
