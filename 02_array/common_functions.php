<?php

$beers = ["Calorus", "London Porter", "Delirium Red", "Corona"];
// echo count($beers); // longitud



// $beers[] = "1";
// array_push($beers, "Added"); // agrega un valor al final
// array_pop($beers); // elimina el último valor
// print_r($beers); // imprime el arreglo: Array ( [0] => ... [1] => ... )


// $lastBeer = array_pop($beers);
// print_r($beers);
// echo "<br>" . "Cerveza eliminada: $lastBeer";



// echo in_array("Corona", $beers) ? "Existe" : "No existe";



$beers2 = ["Calorus 2", "London Porter 2", "Delirium Red 2", "Corona 2"];

$beersMixed = array_merge($beers, $beers2);
print_r($beersMixed);