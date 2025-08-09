<?php

$beers = [
  [
    "name" => "Erdinger",
    "alcohol" => 8.5,
    "country" => "Alemania"
  ],
  [
    "name" => "Erdinger 2",
    "alcohol" => 8.6,
    "country" => "Polonia"
  ],
];

// echo $beers[1]["alcohol"];

// foreach ($beers as $beer) {
//   foreach ($beer as $value) {
//     echo $value . "<br>";
//   }
// }

foreach ($beers as $beer) {
  foreach ($beer as $key => $value) {
    echo $key . ": " . $value . "<br>";
  }
}
