<?php 
// Copiez ce fichier en dbconnection.php et modifiez les valeurs ci-dessous
// DB credentials.
define('DB_HOST','localhost');
define('DB_USER','VOTRE_UTILISATEUR');
define('DB_PASS','VOTRE_MOT_DE_PASSE');
define('DB_NAME','mouha');
// Establish database connection.
try
{
$dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME,DB_USER, DB_PASS,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
}
catch (PDOException $e)
{
exit("Error: " . $e->getMessage());
}
?>
