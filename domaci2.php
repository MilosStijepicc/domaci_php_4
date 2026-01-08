<?php


    $trenutnoVrijeme = date("H");

    if ($trenutnoVrijeme >= 5 && $trenutnoVrijeme < 12) {
        echo "Jutro";
    } elseif ($trenutnoVrijeme >= 12 && $trenutnoVrijeme < 20) {
        echo "Podne";
    } else{
        echo "Noc";
    }

?>
