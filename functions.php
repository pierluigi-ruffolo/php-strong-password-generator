<?php

function generaPassword(int $length): string
{
    $lettere = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $numeri = '0123456789';
    $simboli = '!@#$%^&*()_+-=[]{}|;:,.<>?';
    $poolCaratteri = $lettere . $numeri . $simboli;
    $password = "";
    for ($i = 0; $i < $length; $i++) {
        $min = 0;
        $max = strlen($poolCaratteri) - 1;
        $randomInt = random_int($min, $max);
        $password .= $poolCaratteri[$randomInt];
    }
    return $password;
}
