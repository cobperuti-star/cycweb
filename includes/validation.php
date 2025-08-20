<?php
/** Validaciones del lado servidor */

function is_valid_date(?string $date): bool {
    if (!$date) return true;
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

function is_valid_number($num): bool {
    if ($num === null || $num === '') return true;
    return is_numeric($num);
}
