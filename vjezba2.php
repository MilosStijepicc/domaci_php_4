<?php

    $automobili = [
        "Golf 1",
        "Golf 2",
        "Golf 3"
    ];

    $pronadjenGolf = in_array("Golf 2", $automobili);

    if($pronadjenGolf){
        echo "Pronasli smo najboljeg golfa!";
    }


?>
