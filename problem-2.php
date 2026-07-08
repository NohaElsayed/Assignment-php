<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المسألة 2: الدوال الرياضية</title>
    <!-- Bootstrap 5 RTL CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <!-- Main Card Container -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h1 class="h3 text-center mb-4 fw-bold text-primary">المسألة 2: عملية حسابية</h1>
                        
                        <!-- Input Form -->
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="num1" class="form-label fw-semibold">الرقم الأول:</label>
                                <input type="number" step="any" class="form-control form-control-lg" name="num1" id="num1" placeholder="أدخل الرقم الأول" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="num2" class="form-label fw-semibold">الرقم الثاني:</label>
                                <input type="number" step="any" class="form-control form-control-lg" name="num2" id="num2" placeholder="أدخل الرقم الثاني" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2 fs-5 fw-bold">احسب النتائج</button>
                        </form>

                        <?php
                        // Function to perform calculations
                        function calculateOperations($num1, $num2) {
                            $results = array();
                            
                            // Multiplication (حاصل الضرب)
                            $results['multiplication'] = $num1 * $num2;
                            
                            // Difference (الفرق بينهما)
                            $results['difference'] = $num1 - $num2;
                            
                            // Division (خارج القسمة)
                            if ($num2 != 0) {
                                $results['division'] = $num1 / $num2;
                                $results['division_error'] = false;
                            } else {
                                $results['division'] = "لا يمكن القسمة على صفر";
                                $results['division_error'] = true;
                            }
                            
                            return $results;
                        }

                        // Check if form is submitted
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            // Get and validate inputs
                            $num1 = isset($_POST['num1']) ? floatval($_POST['num1']) : 0;
                            $num2 = isset($_POST['num2']) ? floatval($_POST['num2']) : 0;
                            
                            // Call the function
                            $results = calculateOperations($num1, $num2);
                            
                            // Display results using Bootstrap Alert/Card classes
                            echo '<div class="alert alert-success mt-4 mb-0 border-start border-4 border-success shadow-sm">';
                            echo '<h3 class="alert-heading h5 fw-bold mb-3">النتائج:</h3>';
                            
                            echo '<p class="mb-2 fs-6"><strong>حاصل الضرب:</strong> ' . $num1 . ' × ' . $num2 . ' = <span class="badge bg-primary rounded-pill">' . $results['multiplication'] . '</span></p>';
                            
                            echo '<p class="mb-2 fs-6"><strong>الفرق بينهما:</strong> ' . $num1 . ' - ' . $num2 . ' = <span class="badge bg-info text-dark rounded-pill">' . $results['difference'] . '</span></p>';
                            
                            // Conditional styling for division error
                            $badgeClass = $results['division_error'] ? 'bg-danger' : 'bg-warning text-dark';
                            echo '<p class="mb-0 fs-6 ' . ($results['division_error'] ? 'text-danger fw-bold' : '') . '">';
                            echo '<strong>خارج القسمة:</strong> ' . $num1 . '  ' . $num2 . ' = <span class="badge ' . $badgeClass . ' rounded-pill">' . $results['division'] . '</span>';
                            echo '</p>';
                            
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>