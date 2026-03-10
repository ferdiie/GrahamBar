<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_batch'])) {
    $flavors = isset($_POST['batchType']) ? implode(", ", $_POST['batchType']) : "None";

    // Check if the hidden input actually reached PHP
    $rawExpense = isset($_POST['calculated_expense']) ? floatval($_POST['calculated_expense']) : 0;

    $mangoTubs = intval($_POST['mango_tubs'] ?? 0);
    $cookiesTubs = intval($_POST['cookies_tubs'] ?? 0);

    // Business Logic
    $operatingExpense = $rawExpense * 0.20; // 20% Markup/Labor
    $totalTubs = $mangoTubs + $cookiesTubs;
    $batchQuantityPcs = $totalTubs * 18;

    // Total Cost = Raw + Operating
    $unitCost = ($batchQuantityPcs > 0) ? ($rawExpense + $operatingExpense) / $batchQuantityPcs : 0;
    $expectedSales = $batchQuantityPcs * 20;
    $date = date('Y-m-d');

    // Make sure column names match your DB Screenshot exactly
    $sql = "INSERT INTO sales (Expense, OperatingExpense, BatchQuantity, UnitCost, ExpectedSales, Flavor, MangoTub, CookiesTub, SalesDate) 
            VALUES ('$rawExpense', '$operatingExpense', '$batchQuantityPcs', '$unitCost', '$expectedSales', '$flavors', '$mangoTubs', '$cookiesTubs', '$date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Batch Saved! Total Cost: ₱" . ($rawExpense + $operatingExpense) . "'); window.location.href='tracker.php';</script>";
    } else {
        die("Database Error: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production Tracker</title>
    <link rel="stylesheet" href="tracker.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-logo">G</span>
                <h1 class="brand-name">Graham<span>Bar</span></h1>
            </div>
            <nav class="nav-list">
                <a href="dashboard.php" class="nav-item">
                    <i class="fa-solid fa-house-chimney"></i><span>Dashboard</span>
                </a>
                <a href="tracker.php" class="nav-item active">
                    <i class="fa-solid fa-truck-fast"></i><span>Track</span>
                </a>
                <a href="sales.php" class="nav-item">
                    <i class="fa-solid fa-chart-line"></i><span>Sales Tracker</span>
                </a>
                <a href="inventory.php" class="nav-item">
                    <i class="fa-solid fa-cookie-bite"></i><span>Inventory</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="login.html" class="nav-item logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="workspace">
            <header class="header">
                <h2>Production Tracker</h2>
                <p>Log your batch production details below.</p>
            </header>

            <section class="form-container">
                <form id="batchForm" method="POST" action="tracker.php" class="graham-form-card">
                    <input type="hidden" name="calculated_expense" id="hiddenExpense" value="0">

                    <div class="form-section">
                        <label class="section-label">Flavor</label>
                        <div class="flavor-selector">
                            <label class="flavor-chip"><input type="checkbox" name="batchType[]" value="Mango"
                                    id="mangoCheck"><span class="chip-content">Mango</span></label>
                            <label class="flavor-chip"><input type="checkbox" name="batchType[]"
                                    value="Cookies and Cream" id="cookiesCheck"><span class="chip-content">Cookies &
                                    Cream</span></label>
                        </div>
                    </div>

                    <div class="form-section">
                        <label class="section-label">Ingredients Usage</label>
                        <div class="ingredient-grid">
                            <?php
                            $res = mysqli_query($conn, "SELECT ItemName, unit FROM inventory");
                            while ($row = mysqli_fetch_assoc($res)) {
                                $name = $row['ItemName'];
                                $unit = $row['unit'];
                                echo "
                                <div class='ingredient-row'>
                                    <input type='checkbox' class='custom-check'>
                                    <label class='ing-name'>$name</label>
                                    <div class='qty-wrapper'>
                                        <input type='number' step='0.01' class='qty-input' disabled>
                                        <span>$unit</span>
                                    </div>
                                </div>";
                            }
                            ?>
                        </div>
                    </div>

                    <div class="form-section">
                        <label class="section-label">Tubs Produced</label>
                        <div class="yield-input-group">
                            <input type="number" name="mango_tubs" id="mangoTubs" placeholder="Mango Tubs" disabled>
                            <i class="fa-solid fa-box"></i>
                        </div>
                        <div class="yield-input-group">
                            <input type="number" name="cookies_tubs" id="cookiesTubs" placeholder="Cookies & Cream Tubs"
                                disabled>
                            <i class="fa-solid fa-box"></i>
                        </div>
                    </div>

                    <div id="liveSummary"
                        style="padding: 15px; background: #fff7ec; border-radius: 12px; border: 1px solid #d4a373;">
                        <strong>Raw Expense:</strong> ₱<span id="displayExpense">0.00</span> |
                        <strong>Yield:</strong> <span id="displayPcs">0</span> pcs
                    </div>

                    <button type="submit" name="submit_batch" class="btn-submit">Save Batch Record</button>
                </form>
            </section>
        </main>
    </div>
    <script src="tracker.js"></script>
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production Tracker | Graham Bar</title>
    <link rel="stylesheet" href="tracker.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-logo">G</span>
                <h1 class="brand-name">Graham<span>Bar</span></h1>
            </div>
            <nav class="nav-list">
                <a href="dashboard.html" class="nav-item">
                    <i class="fa-solid fa-house-chimney"></i><span>Dashboard</span>
                </a>
                <a href="tracker.php" class="nav-item active">
                    <i class="fa-solid fa-truck-fast"></i><span>Track</span>
                </a>
                <a href="sales.html" class="nav-item">
                    <i class="fa-solid fa-chart-line"></i><span>Sales Tracker</span>
                </a>
                <a href="inventory.php" class="nav-item">
                    <i class="fa-solid fa-cookie-bite"></i><span>Inventory</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="login.html" class="nav-item logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="workspace">
            <header class="header">
                <h2>Production Tracker</h2>
                <p>Log your ingredients and output for this batch.</p>
            </header>

            <section class="form-container">
                <form id="batchForm" method="POST" action="tracker.php" class="graham-form-card">
                    <input type="hidden" name="calculated_expense" id="hiddenExpense" value="0">

                    <div class="form-section">
                        <label class="section-label">Select Flavor Type</label>
                        <div class="flavor-selector">
                            <label class="flavor-chip">
                                <input type="checkbox" name="batchType[]" value="Mango" id="mangoCheck">
                                <span class="chip-content">Mango</span>
                            </label>
                            <label class="flavor-chip">
                                <input type="checkbox" name="batchType[]" value="Cookies and Cream" id="cookiesCheck">
                                <span class="chip-content">Cookies & Cream</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-section">
                        <label class="section-label">Ingredients & Usage</label>
                        <div class="ingredient-grid">
                            <?php
                            $res = mysqli_query($conn, "SELECT ItemName, unit FROM inventory");
                            while ($row = mysqli_fetch_assoc($res)) {
                                $name = $row['ItemName'];
                                $unit = $row['unit'];
                                echo "
                                <div class='ingredient-row'>
                                    <input type='checkbox' class='custom-check'>
                                    <label class='ing-name'>$name</label>
                                    <div class='qty-wrapper'>
                                        <input type='number' step='0.01' placeholder='0' class='qty-input' disabled>
                                        <span>$unit</span>
                                    </div>
                                </div>";
                            }
                            ?>
                        </div>
                    </div>

                    <div class="form-section">
                        <label class="section-label">Tubs Produced</label>
                        <div class="yield-input-group">
                            <input type="number" name="mango_tubs" id="mangoTubs" placeholder="Mango tubs..." min="0"
                                disabled>
                            <i class="fa-solid fa-box"></i>
                        </div>
                        <div class="yield-input-group">
                            <input type="number" name="cookies_tubs" id="cookiesTubs"
                                placeholder="Cookies & Cream tubs..." min="0" disabled>
                            <i class="fa-solid fa-box"></i>
                        </div>
                    </div>

                    <div id="liveSummary"
                        style="padding: 15px; background: #fff7ec; border-radius: 12px; border: 1px solid #d4a373;">
                        <strong>Raw Expense:</strong> ₱<span id="displayExpense">0.00</span><br>
                        <strong>Estimated Pcs:</strong> <span id="displayPcs">0</span> pcs
                    </div>

                    <button type="submit" name="submit_batch" class="btn-submit">
                        <i class="fa-solid fa-save"></i> Save Batch Record
                    </button>
                </form>
            </section>
        </main>
    </div>
    <script src="tracker.js"></script>
</body>

</html>