<?php
require_once("./src/Core/Db.php");

require_once("./src/Controller/AccueilController.php");

$db = new Db();
$controller = new AccueilController($db);

require_once("./src/Views/accueil.php");
