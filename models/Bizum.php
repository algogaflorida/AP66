<?php
require_once "MetodoPago.php";
require_once "Notificable.php";
require_once "Pagable.php";
require_once "Pago.php";
require_once "PagoElectronico.php";
class Bizum extends Pago implements MetodoPago, Notificable, Pagable, PagoElectronico {

    public function __construct($dinero){
        parent::__construct($dinero);
    }

    public function procesarPago(): void {
        echo "Enviando SMS de confirmación... Bizum de $this->dinero €
        aceptado.";
    }

    public function Notificacion($telefono){
        echo "Se enviará una notificación del pago al teléfono $telefono...";
    }

    public function Pago(){
        echo "La cantidad es pagable tt";
    }

    public function Electronico(){
        echo "Has seleccionado el método de pago electrónico por Bizum";
    }
}