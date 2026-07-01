<?php
function listerProduits(array $products): void {
    foreach ($products as $product) {
        echo "Reference: {$product['ref']} - Libelle: {$product['libelle']} - Prix: {$product['prix']} - Quantite: {$product['quantite']}\n";
    }
}
