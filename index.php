<?php
require_once 'utils/error.php';
require_once 'utils/validator.php';
require_once 'utils/view.php';

require_once 'models/produit.model.php';
require_once 'services/produit.service.php';
require_once 'views/produit.view.php';
require_once 'controllers/produit.controller.php';

require_once 'models/client.model.php';
require_once 'services/client.service.php';
require_once 'views/client.view.php';
require_once 'controllers/client.controller.php';

do {
    echo "\n--- MENU GESTION COMMERCIALE ---\n";
    echo "1. Enregistrer un produit\n";
    echo "2. Archiver un produit\n";
    echo "3. Lister les produits non archives\n";
    echo "4. Lister les produits archives\n";
    echo "5. Enregistrer un client\n";
    echo "6. Lister les clients\n";
    echo "7. Lister les clients sans commande\n";
    echo "8. Quitter\n";
    $choix = saisie("Choisissez une option (1-8): ");
    switch ($choix) {
        case "1":
            saveProduct();
            break;
        case "2":
            archiverProduit();
            break;
        case "3":
            listerProduits($products);
            break;
        case "4":
            listerProduits($productsArchived);
            break;
        case "5":
            saveClient();
            break;
        case "6":
            listerClients($clients);
            break;
        case "7":
            afficherClientsSansCommandes();
            break;
        case "8":
            echo "Au revoir!\n";
            break;
        default:
            echo "Choix invalide.\n";
    }
} while ($choix !== "8");
