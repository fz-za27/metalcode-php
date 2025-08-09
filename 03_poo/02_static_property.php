<?php

$sale = new Sale(10.5, date("Y-m-d"));
$sale = new Sale(10.5, date("Y-m-d"));

// se llama al método "reset"
echo "# de instancias (antes): " . Sale::$count . "<br>";
Sale::reset();

$sale = new Sale(10.5, date("Y-m-d"));
echo "# de instancias (después):" . Sale::$count;

class Sale {
  public $total;
  public $date;
  public static $count;

  public function __construct($total, $date) {
    $this->total = $total;
    $this->date = $date;
    self::$count++;
  }

  public static function reset() {
    self::$count = 0;
  }
}