<?php
require_once "Pago.php";
require_once "MetodoPago.php";
require_once "PagoElectronico.php";
class Tarjeta extends Pago implements MetodoPago, PagoElectronico {

    public function __construct($dinero){
        parent::__construct($dinero);
    }
    
    public function procesarPago(): void{
        echo "Conectando con el banco... Cobrando $this->dinero € de la
        tarjeta.";
    }

    public function Electronico(){
        echo "Has seleccionado el método de pago electrónico por tarjeta";
    }
}