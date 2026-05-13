<?php
include_once ('./src/Views/composant/header.php')
?>
<h1>Magasin d'informatique</h1>

<p>Voici la page inventaire de la boutique</p>

<h2>Produits</h2>

<p>Voici les produits vendu</p>
<?php
$produits = $controller->afficherProduit();
// var_dump($produits);
?>

<h2>La listes des clients</h2>

<?php $customer = $controller->afficherCustomer() ?>

<h2>Les commandes</h2>

<?php $commanndes = $controller->afficherCommandes() ;
    var_dump($commanndes);
?>

<h2>Les promotions</h2>

<?php $promotions = $controller->afficherPromotions() ;
    var_dump($promotions);
?>




<?php
include_once ('./src/Views/composant/footer.php')
?>