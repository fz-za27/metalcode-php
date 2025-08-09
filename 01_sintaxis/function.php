<?php

// hi("Fabian");
// hi("Juan");
// hi("Maria");

function hi ($name) {
  echo "Hola $name" . "<br>";
}



echo add(2, "9");

function add (int $a, int $b): int {
  // $result = $a + $b;
  // return $result;

  return $a + $b;
}