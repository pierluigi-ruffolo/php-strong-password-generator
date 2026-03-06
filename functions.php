<?php

function generaPassword(int $length, string $letters, string $numbers, string $symbols): string
{
    $lettere = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $numeri = '0123456789';
    $simboli = '!@#$%^&*()_+-=[]{}|;:,.<>?';
    $poolCaratteri = "";
    $password = "";

    if ($letters == "on") {
        $poolCaratteri .=  $lettere;
    }
    if ($numbers == "on") {
        $poolCaratteri .=  $numeri;
    }
    if ($symbols == "on") {
        $poolCaratteri .=   $simboli;
    }
    if ($poolCaratteri === "") {
        $poolCaratteri = $lettere . $numeri . $simboli;
    }
    $max = strlen($poolCaratteri) - 1;

    for ($i = 0; $i < $length; $i++) {
        $min = 0;
        $randomInt = random_int($min, $max);
        $password .= $poolCaratteri[$randomInt];
    }
    return $password;
}
