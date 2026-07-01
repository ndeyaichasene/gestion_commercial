<?php
function saveProduct(): void {
    global $products;
    do {
        $errors = [];
        $libelle = saisie("Saisir le libelle: ");
        required($libelle, $errors, "Le libelle est requis", "libelle");
        if (empty($errors["libelle"])) {
            unique($products, $libelle, $errors, "Le libelle doit etre unique", "libelle");
        }
        $prix = saisie("Saisir le prix: ");
        required($prix, $errors, "Le prix est requis", "prix");
        if (empty($errors["prix"])) {
            positive($prix, $errors, "Le prix doit etre positif", "prix");
        }
        $quantite = saisie("Saisir la quantite: ");
        required($quantite, $errors, "La quantite est requise", "quantite");
        if (empty($errors["quantite"])) {
            positive($quantite, $errors, "La quantite doit etre positive", "quantite");
        }
        if (!empty($errors)) {
            showError($errors);
        }
    } while (!empty($errors));
    $newProduct = [
        "ref" => genererReference($products),
        "libelle" => $libelle,
        "prix" => (float)$prix,
        "quantite" => (int)$quantite
    ];
    ajouterProduit($newProduct, $products);
}

function archiverProduit(): void {
    global $products, $productsArchived;
    $value = saisie("Veuillez renseigner le libelle: ");
    $index = getProductByLibelle($products, $value);
    if ($index !== -1) {
        $productsArchived[] = supprimerProduit($index, $products);
    } else {
        echo "Produit non trouve\n";
    }
}
