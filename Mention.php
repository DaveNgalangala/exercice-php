<?php
$notes =0;
$notes = (int) readline("Entrez votre notes : \n");
while($notes > 20){
    echo "Erreur c'est sur 20 ";
    $notes = (int) readline("Entrez votre notes : \n");  
}
if($notes <= 10){
    echo " Insuffisant ";
}
elseif($notes <= 12){
    echo "Passable";
}
elseif($notes <= 14){
    echo "Assez bien";
}
elseif($notes <= 16){
    echo "Bien";
}
else{
    echo"très bien";
}