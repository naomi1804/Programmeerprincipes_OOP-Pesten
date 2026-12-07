<?php

Class Kaart { 
    private $waarde; 
    private $teken; 
    function __construct($waarde,$teken){ 
        $this->waarde = $waarde; 
        $this->teken = $teken; 
        } 
    }

public function GetWaarde(){return $this->waarde;} 
public function GetTeken(){return $this->teken;}

public function ShowKaart(){ 
    // echo hier de waarde van kaart, maar ook het teken.
    echo("de waarde: " + $waarde);
    echo("het teken: " + $teken); 
}

Class Deck{
     public $Kaarten; 
     private $waardes; //(‘2’ t/m ‘10’ , ‘ J’ , ‘Q’ , ‘K’ , ‘A’) 
     private $tekens; //(‘H’ , ‘S’ , ‘R’ , ‘K’) 
     function __construct(){ 
        //deze code word uitgevoerd wanneer het object word aangemaakt. 
        $this->tekens = array(‘H’, ‘S’, ‘R’, ‘K’);
        $this->waardes = array(‘2’, ‘3’,, ‘4’, ‘5’, ‘6’, ‘7’, ‘8’, ‘9’, ‘10’, ‘J’, ‘K’, ‘A’);
        // aanroepen van de functie maakNieuwDeck
        $this->maakNieuwDeck();
        } 
    }

private function maakNieuwDeck(){ 
    $nr = 0; 
    for($T=0; $T < count($this->tekens); $T++){ 
        for($W=0; $W < count($this->waardes); $W++){ 
            $this->Kaarten[$nr] = new Kaart($this->waardes[$W], $this->tekens[$T]); 
            $nr++; 
        } 
    }
}



?>