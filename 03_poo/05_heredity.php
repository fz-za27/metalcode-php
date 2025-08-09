<?php
declare(strict_types=1);

$sale = new Sale(10.5, date("Y-m-d"));
$onlineSale = new OnlineSale(15, date("Y-m-d"), "Targeta");

// echo $onlineSale->createInvoice();
echo $onlineSale->showInfo();

class Sale {
  public float $total;
  public string $date;

  public function __construct($total, $date) {
    $this->total = $total;
    $this->date = $date;
  }

  public function createInvoice(): string {
    return "Se crea la factura";
  }
}

class OnlineSale extends Sale {
  public string $paymentMethod;

  public function __construct(float $total, string $date, string $paymentMethod) {
    parent::__construct($total, $date);

    $this->paymentMethod = $paymentMethod;
  }

  public function showInfo(): string {
    return "La venta tiene un monto de $this->total";
  }
}