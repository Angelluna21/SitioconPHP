<?php
class Bd
{
 private static ?PDO $pdo = null;

 static function pdo(): PDO
 {
  if (self::$pdo === null) {
   // Conexión
   self::$pdo = new PDO(
    "sqlite:bd.db",
    null,
    null,
    [PDO::ATTR_PERSISTENT => false, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
   );

   // 1. Tabla CLIENTE 
   self::$pdo->exec(
    "CREATE TABLE IF NOT EXISTS CLIENTE (
      CLI_ID INTEGER,
      CLI_NOMBRE TEXT NOT NULL,
      CONSTRAINT CLI_PK PRIMARY KEY(CLI_ID),
      CONSTRAINT CLI_NOM_UNQ UNIQUE(CLI_NOMBRE),
      CONSTRAINT CLI_NOM_NV CHECK(LENGTH(CLI_NOMBRE) > 0)
     )"
   );

   // 2. NUEVA Tabla USUARIO
   self::$pdo->exec(
    "CREATE TABLE IF NOT EXISTS USUARIO (
      USU_ID INTEGER PRIMARY KEY AUTOINCREMENT,
      USU_CUE TEXT NOT NULL UNIQUE,
      USU_MATC TEXT NOT NULL
    )"
   );

   // 3. Insertamos usuario por defecto (admin / secreto) SI NO EXISTE
   $check = self::$pdo->query("SELECT COUNT(*) FROM USUARIO");
   if ($check->fetchColumn() == 0) {
       // La contraseña es 'secreto'
       self::$pdo->exec("INSERT INTO USUARIO (USU_CUE, USU_MATC) VALUES ('admin', 'secreto')");
   }
  }
  return self::$pdo;
 }
}