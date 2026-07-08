<?php
// Age check with HTML form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $age = $_POST['age'];
    
    if ($age > 18) {
        echo "<div style='color: green;'>";
        echo "تم الموافقة على تسجيل دخولك للموقع<br>";
        echo "Approval: Your registration is accepted";
        echo "</div>";
    } else {
        echo "<div style='color: red;'>";
        echo "عذراً، عمرك أقل من 18 سنة<br>";
        echo "Sorry, you are under 18 years old";
        echo "</div>";
    }
}
?>

<!-- HTML Form -->
<form method="POST" action="">
    <label>أدخل عمرك / Enter your age:</label><br>
    <input type="number" name="age" required>
    <button type="submit">تحقق / Check</button>
</form>