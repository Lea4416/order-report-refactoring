<?php
include_once ('./src/Views/composant/header.php')
?>
<h1>Magasin d'informatique</h1>

<h2>Client</h2>
<?php 
$customers = $controller->afficherCustomer();
// var_dump($customers);
?>

<h2>Produits</h2>
<?php
$produits = $controller->afficherProduit();
// var_dump($produits);
?>


<h2>Zone de vente</h2>
<?php
$zones = $controller->afficherShippingZones();
var_dump($zones);
?>

<h2>Promotions</h2>
<?php
$promotions = $controller->afficherPromotions();
// var_dump($promotions);
?>

<h2>Commandes</h2>

<?php 
$commandes = $controller->afficherCommandes();
// var_dump($commandes);
?>


<?php
include_once ('./src/Views/composant/footer.php')
?>