<?php

require_once __DIR__ . "/../libservidorphp/manejaErrores.php";
require_once __DIR__ . "/../libservidorphp/recibeTextoObligatorio.php";
require_once __DIR__ . "/../libservidorphp/devuelveCreated.php";
require_once __DIR__ . "/Bd.php";

$nombre = recibeTextoObligatorio("nombre");
$marca = recibeTextoObligatorio("marca");
$precio = recibeTextoObligatorio("precio");

$bd = Bd::conexion();
$stmt = $bd->prepare(
 "INSERT INTO CELULAR (
    CEL_NOMBRE,
    CEL_MARCA,
    CEL_PRECIO
   ) VALUES (
    TRIM(:CEL_NOMBRE),
    TRIM(:CEL_MARCA),
    :CEL_PRECIO
   )"
);

$stmt->execute([
 ":CEL_NOMBRE" => $nombre,
 ":CEL_MARCA" => $marca,
 ":CEL_PRECIO" => $precio
]);

$id = $bd->lastInsertId();

$query = http_build_query(["id" => $id]);

devuelveCreated(
 "/api/celular-vista-modifica.php?$query",
 [
  "id" => ["value" => $id],
  "nombre" => ["value" => $nombre],
  "marca" => ["value" => $marca],
  "precio" => ["value" => $precio]
 ]
);