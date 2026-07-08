<?php
$input = "10, 20, 30, 40, 50";
$rawArray = explode(',', $input);

$sum = 0;
$displayString = "";

// Single loop to clean, sum, and build the display string
foreach ($rawArray as $i => $item) {
    $num = floatval($item);
    $sum += $num;
    
    // Add comma separator if it's not the last item
    $displayString .= $num . ($i < count($rawArray) - 1 ? ", " : "");
}

echo "Array: [$displayString]<br>";
echo "Sum: $sum";
?>