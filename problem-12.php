<?php
$error = "";
$totalBeforeDiscount = 0;
$totalAfterDiscount = 0;
$discount = 0;
$discountAmount = 0;
$showResult = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    
    // Validate inputs
    if (empty($price) || empty($quantity)) {
        $error = "الرجاء إدخال جميع الحقول";
    } elseif (!is_numeric($price) || !is_numeric($quantity)) {
        $error = "الرجاء إدخال أرقام فقط (لا حروف)";
    } elseif ($price < 0 || $quantity < 0) {
        $error = "الرجاء إدخال أرقام موجبة فقط (ليس أرقام سالبة)";
    } else {
        // Calculate total
        $totalBeforeDiscount = $price * $quantity;
        
        // Calculate discount based on total
        if ($totalBeforeDiscount < 1000) {
            $discount = 10;
        } else {
            $discount = 15;
        }
        
        $discountAmount = ($totalBeforeDiscount * $discount) / 100;
        $totalAfterDiscount = $totalBeforeDiscount - $discountAmount;
        $showResult = true;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام حساب الخصم</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h2 class="mb-0"><i class="bi bi-cart-check"></i> نظام حساب الخصم</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="price" class="form-label fw-bold">
                                    <i class="bi bi-currency-dollar"></i> سعر المنتج:
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="price" 
                                       name="price" 
                                       placeholder="أدخل سعر المنتج" 
                                       value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="quantity" class="form-label fw-bold">
                                    <i class="bi bi-box-seam"></i> الكمية المطلوبة:
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="quantity" 
                                       name="quantity" 
                                       placeholder="أدخل الكمية" 
                                       value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : ''; ?>">
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-calculator"></i> احسب الخصم
                                </button>
                            </div>
                        </form>
                        
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($showResult): ?>
                            <div class="alert alert-success mt-3" role="alert">
                                <h5 class="alert-heading"><i class="bi bi-receipt"></i> تفاصيل الفاتورة:</h5>
                                <hr>
                                <div class="mb-2">
                                    <strong>السعر قبل الخصم:</strong> 
                                    <span class="float-end"><?php echo number_format($totalBeforeDiscount, 2); ?> ج.م</span>
                                </div>
                                <div class="mb-2">
                                    <strong>نسبة الخصم:</strong> 
                                    <span class="float-end badge bg-warning text-dark"><?php echo $discount; ?>%</span>
                                </div>
                                <div class="mb-2">
                                    <strong>قيمة الخصم:</strong> 
                                    <span class="float-end text-danger">- <?php echo number_format($discountAmount, 2); ?> ج.م</span>
                                </div>
                                <hr>
                                <div class="mb-0 fs-5">
                                    <strong>السعر بعد الخصم:</strong> 
                                    <span class="float-end fw-bold text-success"><?php echo number_format($totalAfterDiscount, 2); ?> ج.م</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer text-muted text-center">
                        <small>نظام الخصم: أقل من 1000 ج.م = 10% | 1000 ج.م أو أكثر = 15%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

   </body>
</html>