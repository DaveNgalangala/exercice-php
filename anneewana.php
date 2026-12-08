<?php

$year = 0;
$year = (int) readline("Entrer l'année que vous voulez : ");

if(($year % 4 == 0 && $year % 100 != 0)||($year % 400 == 0)){
    echo "L'année ".$year."  est bissextile";
}else{
    echo "L'année ".$year."  n'est bissextile";
}
