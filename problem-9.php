<?php
$tests = array(1, "tariq", 1.5, true, 7, 's', false);

// Using FOR Loop
echo "=== Using FOR Loop ===\n <br>";
for ($i = 0; $i < count($tests); $i++) {
    if (is_bool($tests[$i])) {
        echo ($tests[$i] == true) ? "Yes <br>" : "NO <br>";
    }
}

// Using WHILE Loop
echo "=== Using WHILE Loop === <br>";
$i = 0;
while ($i < count($tests)) {
    if (is_bool($tests[$i])) {
        echo ($tests[$i] == true) ? "Yes <br>" : "NO";
    }
    $i++;
}
?>