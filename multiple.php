<?php

$nombre = 0;
$rep =0;

$nombre = (int) readline("Entrer un nombre pour la multiplication :");
echo " Voici la table de multiplication par 10 de ".$nombre."\n";

for($i=1; $i <= 10; $i++){
    $rep = $nombre * $i ;
    echo $nombre."x".$i."=".$rep."\n";
}