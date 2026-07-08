<?php
// 1. Bubble Sort Function
function RouteBubble($arr) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j+1]) {
                // Modern PHP swap (removes the need for a $temp variable)
                [$arr[$j], $arr[$j+1]] = [$arr[$j+1], $arr[$j]]; 
            }
        }
    }
    return $arr;
}

// 2. Short Manual Print Function (No implode)
function printArray($arr) {
    $str = "";
    foreach ($arr as $i => $v) {
        // If $i is 0 (first item), add nothing. Otherwise, add ", "
        $str .= ($i ? ", " : "") . $v; 
    }
    return $str;
}

// 3. Test and Output
$numbers = [64, 34, 25, 12, 22, 11, 90];

echo "Original Array: " . printArray($numbers) . "<br>";
echo "Sorted Array: " . printArray(RouteBubble($numbers));
?>