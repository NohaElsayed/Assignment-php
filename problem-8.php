<?php
function RouteRandomPass($length) {
    // Using random_bytes for better security
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    
    return $randomString;
}

// Test examples
$number = 8;
echo "Random password of length $number: " . RouteRandomPass($number) . "<br>";
echo "Random password of length 12: " . RouteRandomPass(12);
?>