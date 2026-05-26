<?php

declare(strict_types=1);

const PRODUCT_PRICES = [
    'ceviche' => 8.0,
    'hinojos' => 10.0,
    'paella' => 30.0,
];

function sanitizeString(string $value): string
{
    return trim(filter_var($value, FILTER_SANITIZE_FULL_SPECIAL_CHARS));
}

function calculateBudget(string $producto, int $plazo, array $extras): float
{
    $base = PRODUCT_PRICES[$producto] ?? 0.0;
    $descuento = 0.0;

    if ($plazo > 20) {
        $descuento = $base * 0.10;
    } elseif ($plazo > 10) {
        $descuento = $base * 0.05;
    }

    $total = $base - $descuento;

    foreach ($extras as $extra) {
        $total += match ($extra) {
            'entrega' => 5.0,
            'embalaje' => 3.0,
            'dedicatoria' => 2.0,
            default => 0.0,
        };
    }

    return round($total, 2);
}

function formatEuro(float $amount): string
{
    return number_format($amount, 2, ',', '.') . '€';
}
