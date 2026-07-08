<?php
$films = array("avatar", "Prestige", "avatar", "Prestige");
$keyword = "avatar";

// Initialize a counter
$count = 0;

// Loop through the array
foreach ($films as $film) {
    // Check if the current film matches the keyword
    if ($film == $keyword) {
        $count++; // Increment the counter
    }
}

echo "The movie '$keyword' appears $count times.";
// Output: The movie 'avatar' appears 2 times.
?>