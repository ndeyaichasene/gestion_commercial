<?php
function getProductByLibelle(array $products, string $value): int {
    foreach ($products as $index => $product) {
        if ($product["libelle"] === $value) {
            return $index;
        }
    }
    return -1;
}
