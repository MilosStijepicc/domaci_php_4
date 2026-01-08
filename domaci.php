<?php

    $ime = "ADminiSTrAtoR";
    $lozinka = "mojaSifraJeSigurna";

    if(strtolower($ime) == "administrator" and $lozinka == "mojaSifraJeSigurna"){
        echo "Dobrodosao administratore!";
    }
    else{
        echo "Niste administrator, ali dobrodosli svakako :)";
    }
?>