<?php

$sale = new Sale(10.5, date("Y-m-d"));
$concept = new Concept("Esta es una descripcion", 11.1);

$sale->addConcept($concept);

class Sale {
  public $total;
  public $date;
  public array $concepts;

  public function __construct($total, $date) {
    $this->total = $total;
    $this->date = $date;
    $this->concepts = [];
  }

  public function addConcept (Concept $concept) {
    $this->concepts[] = $concept;
  }
}

class Concept {
  public string $description;
  public int|float $cantidad;

  public function __construct(string $description, int|float $cantidad) {
    $this->description = $description;
    $this->cantidad = $cantidad;
  }
}