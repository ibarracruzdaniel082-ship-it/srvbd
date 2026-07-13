<?php

require_once __DIR__ . "/../libservidorphp/manejaErrores.php";
require_once __DIR__ . "/../libservidorphp/devuelveJson.php";
require_once __DIR__ . "/Bd.php";

$bd = Bd::conexion();
$stmt = $bd->query(
 "SELECT CEL_ID, CEL_NOMBRE, CEL_MARCA, CEL_PRECIO
  FROM CELULAR
  ORDER BY CEL_NOMBRE"
);
$lista = $stmt->fetchAll(PDO::FETCH_ASSOC);

$render = "";
foreach ($lista as $modelo) {

 $id = $modelo["CEL_ID"];
 $query = htmlentities(http_build_query(["id" => $id]));
 $urlModifica = "modifica.html?$query";

 $nombre = htmlentities($modelo["CEL_NOMBRE"]);
 $marca = htmlentities($modelo["CEL_MARCA"]);
 $precio = htmlentities($modelo["CEL_PRECIO"]);

 $render .=
  "<li>
    <p>
      <a href='$urlModifica'>
        $nombre - $marca - $$precio
      </a>
    </p>
   </li>";
}

devuelveJson(["lista" => ["innerHTML" => $render]]);