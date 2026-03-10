<?php
require_once 'db.php';

// --- BACKEND ROUTE SWITCHER ---
// This part only runs when JavaScript "calls" the page in the background
if (isset($_GET['action'])) {
  header('Content-Type: application/json');
  $data = json_decode(file_get_contents("php://input"), true);
  $action = $_GET['action'];

  // ACTION: ADD ITEM
  if ($action === 'add') {
    // 1. Insert Item
    $stmt = $conn->prepare("INSERT INTO inventory (ItemName, Unit) VALUES (?, ?)");
    $stmt->bind_param("ss", $data['name'], $data['unit']);
    $stmt->execute();
    $id = $conn->insert_id;

    // 2. Insert Stock (Prepared)
    $stmtStock = $conn->prepare("INSERT INTO stock (InventoryID, AddStock, DateOfStock) VALUES (?, ?, CURDATE())");
    $stmtStock->bind_param("ii", $id, $data['stock']);
    $stmtStock->execute();

    // 3. Insert Price (Prepared)
    $stmtPrice = $conn->prepare("INSERT INTO pricehistory (InventoryID, NewPrice, ChangedDate) VALUES (?, ?, CURDATE())");
    $stmtPrice->bind_param("id", $id, $data['price']);
    $stmtPrice->execute();

    echo json_encode(["success" => true]);
    exit;
  }

  // ACTION: UPDATE ITEM
  if ($action === 'update') {
    $id = $data['inventoryID'];

    // 1. Update basic info
    $stmt = $conn->prepare("UPDATE inventory SET ItemName = ?, Unit = ? WHERE InventoryID = ?");
    $stmt->bind_param("ssi", $data['name'], $data['unit'], $id);
    $stmt->execute();

    // 2. Update Stock logic
    // We check if a stock record exists. If yes, update it. If not, create it.
    $checkStock = $conn->query("SELECT StockID FROM stock WHERE InventoryID = $id LIMIT 1");
    if ($checkStock->num_rows > 0) {
      $stmtUpdateStock = $conn->prepare("UPDATE stock SET AddStock = ? WHERE InventoryID = ? ORDER BY StockID DESC LIMIT 1");
      $stmtUpdateStock->bind_param("ii", $data['stock'], $id);
      $stmtUpdateStock->execute();
    } else {
      $stmtInsertStock = $conn->prepare("INSERT INTO stock (InventoryID, AddStock, DateOfStock) VALUES (?, ?, CURDATE())");
      $stmtInsertStock->bind_param("ii", $id, $data['stock']);
      $stmtInsertStock->execute();
    }

    // 3. Always insert a new Price History record
    $stmtPrice = $conn->prepare("INSERT INTO pricehistory (InventoryID, NewPrice, ChangedDate) VALUES (?, ?, CURDATE())");
    $stmtPrice->bind_param("id", $id, $data['price']);
    $stmtPrice->execute();

    echo json_encode(["success" => true]);
    exit;
  }

  // ACTION: DELETE ITEM
  if ($action === 'delete') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM stock WHERE InventoryID = $id");
    $conn->query("DELETE FROM pricehistory WHERE InventoryID = $id");
    $conn->query("DELETE FROM inventory WHERE InventoryID = $id");
    echo json_encode(["success" => true]);
    exit;
  }

  // ACTION: FETCH HISTORY
  if ($action === 'fetch_history') {
    $id = $_GET['id'];
    $res = $conn->query("SELECT NewPrice, ChangedDate FROM pricehistory WHERE InventoryID = $id ORDER BY ChangedDate DESC");
    echo json_encode($res->fetch_all(MYSQLI_ASSOC));
    exit;
  }
}

// --- NORMAL PAGE LOAD LOGIC ---
$sql = "SELECT 
            i.InventoryID, i.ItemName, i.Unit, 
            s.AddStock as CurrentStock, 
            p.NewPrice as CurrentPrice, 
            p.ChangedDate as LastUpdated
        FROM inventory i
        LEFT JOIN (SELECT InventoryID, AddStock FROM stock WHERE StockID IN (SELECT MAX(StockID) FROM stock GROUP BY InventoryID)) s ON i.InventoryID = s.InventoryID
        LEFT JOIN (SELECT InventoryID, NewPrice, ChangedDate FROM pricehistory WHERE PriceHistoryID IN (SELECT MAX(PriceHistoryID) FROM pricehistory GROUP BY InventoryID)) p ON i.InventoryID = p.InventoryID";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inventory | Graham Bar</title>
  <link rel="stylesheet" href="inventory.css" />
  <link
    href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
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
        <a href="dashboard.php" class="nav-item">
          <i class="fa-solid fa-house-chimney"></i><span>Dashboard</span>
        </a>
        <a href="tracker.php" class="nav-item">
          <i class="fa-solid fa-truck-fast"></i><span>Track</span>
        </a>
        <a href="sales.php" class="nav-item">
          <i class="fa-solid fa-chart-line"></i><span>Sales Tracker</span>
        </a>
        <a href="inventory.php" class="nav-item active">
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
        <div class="welcome">
          <h2>Supplies & Inventory</h2>
          <p>Select an item row to manage stock or update pricing.</p>
        </div>
        <div class="actions">
          <button class="save-btn" id="openAddModal">
            <i class="fa-solid fa-plus"></i> Add Item
          </button>
        </div>
      </header>

      <section class="table-container">
        <table class="graham-table">
          <thead>
            <tr>
              <th>Item Name</th>
              <th>Stock</th>
              <th>Unit</th>
              <th>Price</th>
              <th>Last Updated</th>
            </tr>
          </thead>
          <tbody id="inventoryBody">
            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                  <td><?php echo $row['ItemName']; ?></td>
                  <td><?php echo $row['CurrentStock']; ?></td>
                  <td><?php echo $row['Unit']; ?></td>
                  <td style="font-weight: 700; color: #1E7E34;">
                    ₱<?php echo number_format($row['CurrentPrice'], 2); ?>
                  </td>
                  <td><?php echo $row['LastUpdated']; ?></td>
                </tr>
              <?php endwhile; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>

  <div id="addItemModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Add New Supply</h3>
        <span class="close-modal" id="closeAddModal">&times;</span>
      </div>
      <form id="addItemForm">
        <div class="form-group">
          <label class="modal-label">Item Name</label>
          <input type="text" id="newName" class="edit-input-modal" required />
        </div>
        <div class="form-row" style="display: flex; gap: 10px">
          <div style="flex: 1">
            <label class="modal-label">Stock</label>
            <input type="number" id="newStock" class="edit-input-modal" required />
          </div>
          <div style="flex: 1">
            <label class="modal-label">Unit</label>
            <input type="text" id="newUnit" class="edit-input-modal" placeholder="cans, pkts..." required />
          </div>
        </div>
        <div class="form-group">
          <label class="modal-label">Price (₱)</label>
          <input type="number" step="0.01" id="newPrice" class="edit-input-modal" required />
        </div>
        <button type="submit" class="save-btn" style="width: 100%; margin-top: 20px; justify-content: center">
          Add to Inventory
        </button>
      </form>
    </div>
  </div>

  <div id="editModal" class="modal">
    <div class="modal-content edit-modal-width">
      <div class="modal-header">
        <h3>Manage Item</h3>
        <span class="close-modal" id="closeEditModal">&times;</span>
      </div>

      <form id="editItemForm">
        <input type="hidden" id="editIndex" />

        <label class="modal-label">Item Name</label>
        <input type="text" id="editName" class="edit-input-modal" required />

        <div class="form-row">
          <div class="form-col">
            <label class="modal-label">Stock</label>
            <input type="number" id="editStock" class="edit-input-modal" required />
          </div>
          <div class="form-col">
            <label class="modal-label">Unit</label>
            <input type="text" id="editUnit" class="edit-input-modal" required />
          </div>
        </div>

        <label class="modal-label">Current Price (₱)</label>
        <input type="number" step="0.01" id="editPrice" class="edit-input-modal" required />

        <div class="history-container">
          <h4 class="history-title">
            <i class="fa-solid fa-clock-rotate-left"></i> Price History
          </h4>
          <div class="history-scroll-area">
            <table class="history-mini-table">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Price</th>
                </tr>
              </thead>
              <tbody id="modalHistoryBody"></tbody>
            </table>
          </div>
        </div>

        <div class="modal-actions">
          <button type="button" id="deleteBtn" class="delete-btn">
            <i class="fa-solid fa-trash-can"></i> Delete
          </button>
          <button type="submit" class="save-modal-btn">Save Changes</button>
        </div>
      </form>
    </div>
  </div>

  <script src="inventory.js"></script>
</body>

</html>