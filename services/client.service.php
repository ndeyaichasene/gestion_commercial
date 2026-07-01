<?php
function recupererClientsSansCommandes(array $clients, array $commandes): array {
    $clientsSansCommandes = [];
    $clientIndicesAvecCommandes = [];
    foreach ($commandes as $commande) {
        $clientIndicesAvecCommandes[$commande['client']] = true;
    }
    foreach ($clients as $index => $client) {
        if (!isset($clientIndicesAvecCommandes[$index])) {
            $clientsSansCommandes[] = $client;
        }
    }
    return $clientsSansCommandes;
}
