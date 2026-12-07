<?php

$nom = "Dave";
$age = 30;
$ville = "Kinshasa";
$homme = true;

$prix = 250;
$tva = 0.18;
$TTC = $prix * (1 + $tva);

echo "Je m'appelle " . $nom . ", j'ai " . $age . " ans et j'habite à " . $ville . ". \n";
echo "Le prix HT est de " . $prix . " FC et la TVA est de " . ($TTC - $prix) . " FC.\n";
echo "Le prix TTC est de " . $TTC . " FC.\n";

var_dump($nom);
var_dump($age);
var_dump($tva);
var_dump($homme);