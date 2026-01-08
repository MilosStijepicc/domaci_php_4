<?php

    $godinaRodjenja = 1993;

    if ($godinaRodjenja == 1992) {
        echo "Imate 34 godine";
    }
    else if ($godinaRodjenja == 1999) {
        echo "Imate 27 godina";
    }
    else {
        $trenutnaGodina = date('Y');
        $godine = $trenutnaGodina - $godinaRodjenja;
        echo "Imate $godine godina.";
    }

?>
