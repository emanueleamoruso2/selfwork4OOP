<?php
// Dato il seguente codice di partenza:
class Car {
  private $num_telaio;
  public function __construct($_numtelaio){
    $this->num_telaio=$_numtelaio;
  }
  private function telaio(){
    echo "numero di Telaio " . $this->num_telaio . "";
  }
  public function mostraTelaio(){
    echo $this->telaio();
  }
}

class Fiat extends Car {
    protected $targa;
    protected $name;
    public function __construct($_numtelaio,$name,$targa){
    parent:: __construct($_numtelaio);
    $this->targa=$targa;
    $this->name=$name;}
    public function InfoMacchina(){
        echo "La mia macchina è $this->name, con targa $this->targa e ";
        echo Parent::mostraTelaio();
    }
}
// Completa la classe Fiat con le strutture mancanti e, utilizzando il livello di severita' che ritieni piu' opportuno, estendi i metodi per stampare a terminale la seguente frase: “La mia macchina e' Opel, con targa ND 123 OJ e nmero di Telaio 1234“.

$Opel= new Fiat("1234","Opel","ND 123 OJ");
$Opel->InfoMacchina();