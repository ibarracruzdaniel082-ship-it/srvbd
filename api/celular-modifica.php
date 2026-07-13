<?php

require_once __DIR__ . "/../libservidorphp/manejaErrores.php";
require_once __DIR__ . "/../libservidorphp/recibeEnteroObligatorio.php";
require_once __DIR__ . "/../libservidorphp/recibeTextoObligatorio.php";
require_once __DIR__ . "/../libservidorphp/devuelveJson.php";
require_once __DIR__ . "/Bd.php";

$id = recibeEnteroObligatorio("id");
$nombre = recibeTextoObligatorio("nombre");
$marca = recibeTextoObligatorio("marca");
$precio = recibeTextoObligatorio("precio");

$bd = Bd::conexion();
$stmt = $bd->prepare(
 "UPDATE CELULAR
   SET
    CEL_NOMBRE = TRIM(:CEL_NOMBRE),
    CEL_MARCA = TRIM(:CEL_MARCA),
    CEL_PRECIO = :CEL_PRECIO
   WHERE
    CEL_ID = :CEL_ID"
);

$stmt->execute([
 ":CEL_NOMBRE" => $nombre,
 ":CEL_MARCA" => $marca,
 ":CEL_PRECIO" => $precio,
 ":CEL_ID" => $id,
]);

devuelveJson([
 "id" => ["value" => $id],
 "nombre" => ["value" => $nombre],
 "marca" => ["value" => $marca],
 "precio" => ["value" => $precio],
]);