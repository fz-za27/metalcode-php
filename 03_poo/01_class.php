<?php

// $sale = new Sale();
// $sale->total = 10.5;
// $sale->date = date("Y-m-d");


$sale = new Sale(10.5, date("Y-m-d"));

// $sale->createInvoice();

// echo gettype($sale);
// print_r($sale);

class Sale {
  public $total;
  public $date;

  public function __construct($total, $date) {
    $this->total = $total;
    $this->date = $date;
  }

  public function __destruct() {
    // echo "Se ha eliminado el objeto";
  }

  public function createInvoice() {
    // echo "Se crea la factura";
  }
}