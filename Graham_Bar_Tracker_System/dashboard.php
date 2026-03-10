<?php
include 'db.php';

// 1. Fetch Monthly Revenue (Sum of profit/price for current month)
$revenue_query = "SELECT SUM(ExpectedSales) as total_revenue FROM sales WHERE MONTH(SalesDate) = MONTH(CURRENT_DATE())";
$revenue_result = mysqli_query($conn, $revenue_query);
$revenue_data = mysqli_fetch_assoc($revenue_result);
$monthly_revenue = $revenue_data['total_revenue'] ?? 0;

// 2. Fetch Total Batches (Count of batch entries)
$batch_query = "SELECT COUNT(*) as total_batches FROM sales";
$batch_result = mysqli_query($conn, $batch_query);
$batch_data = mysqli_fetch_assoc($batch_result);
$total_batches = $batch_data['total_batches'] ?? 0;

// 3. Fetch Total Bars (Sum of pieces/bars produced)
$bars_query = "SELECT SUM(BatchQuantity) as total_bars FROM sales";
$bars_result = mysqli_query($conn, $bars_query);
$bars_data = mysqli_fetch_assoc($bars_result);
$total_bars = $bars_data['total_bars'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Graham Bar | Admin</title>
  <link rel="stylesheet" href="dashboard.css" />
  <link
    href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>

<body>
  <div class="app-container">
    <aside class="sidebar">
      <div class="brand">
        <span class="brand-logo">G</span>
        <h1 class="brand-name">Graham<span>Bar</span></h1>
      </div>
      <nav class="nav-list">
        <a href="dashboard.php" class="nav-item active"><i
            class="fa-solid fa-house-chimney"></i><span>Dashboard</span></a>
        <a href="tracker.php" class="nav-item"><i class="fa-solid fa-truck-fast"></i><span>Track</span></a>
        <a href="sales.php" class="nav-item"><i class="fa-solid fa-chart-line"></i><span>Sales Tracker</span></a>
        <a href="inventory.php" class="nav-item"><i class="fa-solid fa-cookie-bite"></i><span>Inventory</span></a>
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
        <div class="welcome">
          <h2>Afternoon, Baker.</h2>
          <p>Here’s what’s happening with your graham shop today.</p>
        </div>
        <div class="header-actions">
          <button class="icon-btn"><i class="fa-regular fa-bell"></i></button>
          <div class="avatar"></div>
        </div>
      </header>

      <section class="stats-row">
        <div class="stat-card">
          <span class="label">Monthly Revenue</span>
          <span class="value">₱<?php echo number_format($monthly_revenue, 2); ?></span>
        </div>

        <div class="stat-card">
          <span class="label">Batches Made</span>
          <span class="value"><?php echo number_format($total_batches); ?></span>
        </div>

        <div class="stat-card">
          <span class="label">Total Bars</span>
          <span class="value"><?php echo number_format($total_bars); ?></span>
        </div>
      </section>
    </main>
  </div>
</body>

</html>