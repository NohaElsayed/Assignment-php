<?php
// 1. Define the array and the keyword
$films = array("Fast", "Predestination", "Persuit", "Prestige");
$keyword = "avatar";

// 2. Initialize the result as "no" (assuming we won't find it)
$result = "no";

// 3. Loop through the array
foreach ($films as $film) {
    
    // Check if the current film matches the keyword
    if ($film == $keyword) {
        $result = "yes"; // Change result to yes
        break;           // Exit the loop immediately (as requested in the image)
    }
}

// 4. Print the final result
echo $result; 
?>