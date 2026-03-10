<?php
include 'db.php';

// 1. Fetch data from the sales table
$query = "SELECT * FROM sales ORDER BY SalesDate DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sales Tracker | Graham Bar</title>
  <link rel="stylesheet" href="sales.css">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        <a href="tracker.php" class="nav-item">
          <i class="fa-solid fa-truck-fast"></i><span>Track</span>
        </a>
        <a href="sales.php" class="nav-item active">
          <i class="fa-solid fa-chart-line"></i><span>Sales Tracker</span>
        </a>
        <a href="inventory.php" class="nav-item">
          <i class="fa-solid fa-cookie-bite"></i><span>Inventory</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <a href="login.html" class="nav-item logout">
          <i class="fa-solid fa-arrow-right-from-bracket"></i><span>Logout</span>
        </a>
      </div>
    </aside>

    <main class="workspace">
      <header class="header">
        <div class="welcome">
          <h2>Sales History</h2>
          <p>Review and manage your batch production logs.</p>
        </div>
      </header>

      <section class="table-container">
        <table class="graham-table">
          <thead>
            <tr>
              <th>No.</th>
              <th>Date</th>
              <th>Flavor</th>
              <th>Expense</th>
              <th>Operating Expense</th>
              <th>Prod. Quantity</th>
              <th>Unit Cost</th>
              <th>Expected Sales</th>
              <th>Profit</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (mysqli_num_rows($result) > 0):
              $count = 1;
              while ($row = mysqli_fetch_assoc($result)):
                // Logic: Profit = Expected Sales - (Raw Expense + Operating Expense)
                $totalExpenses = $row['Expense'] + $row['OperatingExpense'];
                $profit = $row['ExpectedSales'] - $totalExpenses;
                ?>
                <tr>
                  <td data-label="No."><?php echo $count++; ?></td>
                  <td data-label="Date"><?php echo $row['SalesDate']; ?></td>
                  <td data-label="Flavor"><?php echo $row['Flavor']; ?></td>
                  <td data-label="Expense">₱<?php echo number_format($row['Expense'], 2); ?></td>
                  <td data-label="Operating Expense">₱<?php echo number_format($row['OperatingExpense'], 2); ?></td>
                  <td data-label="Prod. Quantity"><?php echo $row['BatchQuantity']; ?> pcs</td>
                  <td data-label="Unit Cost">₱<?php echo number_format($row['UnitCost'], 2); ?></td>
                  <td data-label="Expected Sales">₱<?php echo number_format($row['ExpectedSales'], 2); ?></td>
                  <td data-label="Profit" class="profit-value">
                    ₱<?php echo number_format($profit, 2); ?>
                  </td>
                </tr>
                <?php
              endwhile;
            else:
              ?>
              <tr>
                <td colspan="9" style="text-align: center;">No batch records found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>

</html>