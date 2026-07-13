<?php

class Bd
{
 private static ?PDO $pdo = null;

 static function conexion(): PDO
 {
  if (self::$pdo === null) {

   self::$pdo = new PDO(
    "sqlite:" . __DIR__ . "/srvbd.db",
    null,
    null,
    [
      PDO::ATTR_PERSISTENT => false,
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]
   );

   self::$pdo->exec(
    "CREATE TABLE IF NOT EXISTS CELULAR (
      CEL_ID INTEGER,
      CEL_NOMBRE TEXT NOT NULL,
      CEL_MARCA TEXT NOT NULL,
      CEL_PRECIO REAL NOT NULL,
      CONSTRAINT PK_CEL PRIMARY KEY(CEL_ID),
      CONSTRAINT UQ_CEL_NOM UNIQUE(CEL_NOMBRE),
      CONSTRAINT CHK_CEL_NOM CHECK(LENGTH(CEL_NOMBRE) > 0)
     )"
   );
  }

  return self::$pdo;
 }
}