<?php
//1. Activamos el tipado para php 8x
declare(strict_types=1);
//verificar si los datos llegan a traves del metodo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// resepcion (formulario ) y conversion de tipos (casteo/parceo)
//Utilizamos un operador ?? null si el dato no existe
$ componenteRecibido = ($_POST['componente'] ?? '');
$ cantidadRecibida = (int) ($_POST['cantidad'] ?? 0);
//trabajamos con el checkbox
$esInstitucional = isset($_POST['institucional']) ? true : false;
//Estructura de control funcion de php 8.x 'match' equivalente a un switch 
$precioUnitario = match ($componenteRecibido) {
    'procesador' => 350.00,
    'ram' => 85,00,
    'almacenamiento' => 120.25,
    default => 0.00,
};

//operadores y expresiones
$subtotal = $precioUnitario * $cantidad;
// declaramos el descuento
$descuento = 0.00;
//estrcuctura de control para aplicar la logica del negocio
if($esInstitucional) {
    $descuento = 0.10; //descuento del 10% para compras 
}
// expresion final
$totalPagar = $subtotal - $descuento;

?/