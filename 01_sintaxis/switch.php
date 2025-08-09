<?php
$month = 70;

switch($month) {
  case 1:
  case 2:
  case 12:
    echo "Es invierno";
    break;
  case 3:
  case 4:
  case 5:
    echo "Es primavera";
    break;
  case 6:
  case 7:
  case 8:
    echo "Es verano";
    break;
  default:
    echo "Dato inválido";
}