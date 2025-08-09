<?php
// echo "Hola Mundo";
// echo "Hola Mundo 2";
// echo "Hola Mundo 3";

$age = 1;

if ($age === 18) {
  echo "Tienes 18";
} elseif ($age > 18 && $age < 60) {
  echo "Eres mayor de edad";
} elseif ($age >= 60) {
  echo "Eres de la tercera edad";
} else {
  echo "Eres menor de edad";
}

// if ($age > 18) {
//   echo "Eres adulto mayor";
// }