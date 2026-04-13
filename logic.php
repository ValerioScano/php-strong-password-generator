<?php

$uppercase = [
    'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M',
    'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'
];

$lowercase = [
    'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm',
    'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z'
];

$numbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

$special = [
    '!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '-', '_', '=', '+',
    '[', ']', '{', '}', '|', ';', ':', '\'', '"', ',', '.', '<', '>', '?',
    '/', '`', '~', '\\'
];

$all = [
    'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M',
    'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
    'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm',
    'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z',
    '0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
    '!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '-', '_', '=', '+',
    '[', ']', '{', '}', '|', ';', ':', '\'', '"', ',', '.', '<', '>', '?',
    '/', '`', '~', '\\'
];
?>

<?php
    function generaPwd(int $length, array $array) {  
    $password = "";
        for ($i = 0; $i < $length; $i++) {
            $password .= $array[rand(0, count($array)-1)];
        }
        return $password;
    }
   
    if (isset($_GET["length"])) {
    $length = (int)$_GET["length"];

    $selectedCharacters=[];
    
    if (isset($_GET["uppercase"])) {
    $selectedCharacters = array_merge($uppercase, $selectedCharacters);
    }
    if (isset($_GET["lowercase"])) {
    $selectedCharacters = array_merge($lowercase, $selectedCharacters);
    }
    if (isset($_GET["numbers"])) {
    $selectedCharacters = array_merge($numbers, $selectedCharacters);
    }
    if (isset($_GET["special"])) {
    $selectedCharacters = array_merge($special, $selectedCharacters);
    }
    if (count($selectedCharacters) == 0) {
                $selectedCharacters = $all;
    }

    $password = generaPwd($length, $selectedCharacters);
    $_SESSION["password"] = $password;
    }
    

    
  


    
    
    
?>