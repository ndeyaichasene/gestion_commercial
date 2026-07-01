<?php
function required(string $value, array &$errors, string $errorRequired, string $fieldName = "libelle"): void {
    if (empty($value) && $value !== "0") {
        $errors[$fieldName] = $errorRequired;
    }
}

function unique(array $datas, string $value, array &$errors, string $errorUnique, string $key = "libelle"): void {
    foreach ($datas as $data) {
        if (isset($data[$key]) && $data[$key] === $value) {
            $errors[$key] = $errorUnique;
            return;
        }
    }
}

function positive(mixed $value, array &$errors, string $errorPositive, string $fieldName): void {
    if (!is_numeric($value) || $value <= 0) {
        $errors[$fieldName] = $errorPositive;
    }
}
