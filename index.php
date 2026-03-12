<?php
// Fonction addition de deux nombres
$number1=10;
$number2=20;

function sum($number1,$number2){
    $result=$number1+$number2;
    return $result;
}

echo "<p> Le résultat de ".$number1." + ".$number2." est de : ".sum($number1,$number2)."</p>";


// boucle for affichage de 10 à 1
for ($i=10; $i>=1 ; $i--) {
    echo "<p>$i</p>";
}

//variable de type tableau : fonction pour afficher les indexs pairs
$myTab=["Jeff","Mathieu","Yann","Yoann"];

function displayTab($myTab){
    for ($i=0; $i<sizeof($myTab) ; $i++) {
      if ($i % 2 ===0) {
        echo "<p>$myTab[$i]</p>";
        }
    }
}
displayTab($myTab);

?> 
