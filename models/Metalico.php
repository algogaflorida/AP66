<?php
class Metalico extends Pago implements MetodoPago, PagoMetalico {
    public function __construct($dinero){
        parent::__construct($dinero);
    }

    public function Tipo(){
        echo "Has decidido utilizar el método de pago en metálico";
    }

    public function procesarPago(): void {
        echo "Enviando SMS de confirmación... Bizum de $this->dinero €
        aceptado.";
    }
}