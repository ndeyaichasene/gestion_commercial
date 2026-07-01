<?php
function saveClient(): void {
    global $clients;
    do {
        $errors = [];
        $nomPrenom = saisie("Saisir le nom complet: ");
        required($nomPrenom, $errors, "Le nom est requis", "nomPrenom");
        $tel = saisie("Saisir le telephone: ");
        required($tel, $errors, "Le telephone est requis", "tel");
        if (empty($errors["tel"])) {
            unique($clients, $tel, $errors, "Le telephone doit etre unique", "tel");
        }
        $address = saisie("Saisir l'adresse: ");
        if (!empty($errors)) {
            showError($errors);
        }
    } while (!empty($errors));
    $newClient = [
        "nomPrenom" => $nomPrenom,
        "tel" => $tel,
        "address" => $address
    ];
    ajouterClient($newClient, $clients);
}

function afficherClientsSansCommandes(): void {
    global $clients, $commandes;
    $clientsData = recupererClients($clients);
    $clientsSansCommandes = recupererClientsSansCommandes($clientsData, $commandes);
    listerClientsSansCommandes($clientsSansCommandes);
}
