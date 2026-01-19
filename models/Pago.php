<?php
abstract class Pago {
    protected $dinero;

    public function __construct($dinero){
        $this->dinero = $dinero;
    }
}