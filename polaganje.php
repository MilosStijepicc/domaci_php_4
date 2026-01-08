<?php

    $godine = 18;
    $kazne = false;

    if($godine >= 18 and !$kazne){
        echo "Mozete polagati za automobil";
    }
    else{
        echo "Niste ispunili uslove.";
    }

?>
