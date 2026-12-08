<?php
$age = 0;
$age = (int) readline("Bienvenu a l'hotel kuzu, pesa age : \n");
if($age < 18){
    echo "Oza kk na ".$age." ans, tu ne peux pas entrer.";
}else if($age == 18){
    echo "Bravo tu as ".$age." ans, tu es mangeable";
}else{
    echo"Bienvenue Karaba vénérer maîtresse";
}