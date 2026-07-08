<?php
$arr1 = ['a', 'b', 'c', 'd']; // Short array syntax
$arr2 = ['c', 'd', 'e', 'f'];

$commonValues = [];

// Loop through first array
foreach ($arr1 as $value1) {
    // Check if value exists in second array
    foreach ($arr2 as $value2) {
        if ($value1 === $value2) {
            $commonValues[] = $value1;
            break; // Stop checking once found
        }
    }
}

// Output the result without implode
foreach ($commonValues as $i => $value) {
    // If $i is 0 (first item), add nothing. Otherwise, add " - "
    echo ($i ? " - " : "") . $value; 
}
?>