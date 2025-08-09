<?php

// $sale = new Sale(10.5, date("Y-m-d"));
// echo gettype($sale->total);
// echo gettype($sale->date);

$sale = new Sale(10.5, date("Y-m-d"));
$concept = new Concept("Esta es una descripción", 11.0);

$sale->addConcept($concept);

print_r($sale->concepts);

class Sale {
  public float $total;
  public string $date;
  public array $concepts;

  public function __construct(float $total, string $date) {
    $this->total = $total;
    $this->date = $date;
    $this->concepts = [];
  }

  public function addConcept(Concept $concept) {
    $this->concepts[] = $concept;
  }
}

class Concept {
  public string $description;
  public float $cantidad;

  public function __construct(string $description, float $cantidad) {
    $this->description = $description;
    $this->cantidad = $cantidad;
  }
}