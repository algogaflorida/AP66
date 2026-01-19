<?php
require_once "models/Bizum.php";
require_once "models/Tarjeta.php";

$tarjeta = new Tarjeta("50");
$bizum = new Bizum("20");

$bizum->Pago();
echo "<br>-----------<br>";
$bizum->Notificacion("633771924");
echo "<br>-----------<br>";
$bizum->procesarPago();
echo "<br>";
$tarjeta->procesarPago("50");