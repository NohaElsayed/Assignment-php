<?php
$tests = array(5, 4, 9, 3, 1, 7, 5, 8, 6);

// Assume the first number is the largest initially
$max = $tests[0];

// Loop through the array to check every number
foreach ($tests as $number) {
    if ($number > $max) {
        $max = $number;
    }
}

echo $max;
// Output: 9
?>