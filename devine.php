<?php
$nombre = random_int(1, 100);
$input = 0;
$try = 0;

while($try <= 5){
    $input = (int) readline("Devine un nombre entre 1 et 100 :  ");
    if($input > $nombre){
        echo "Le nombre est plus petit \n";
    }elseif($input < $nombre){
        echo "Le nombre est plus grand \n";
    }elseif($input == $nombre){
        echo "Bravo, tu as trouver le nombre ".$nombre. "\n";
    }
    $try++;
}
echo "Désolé tu as essayer plus de 5 fois";