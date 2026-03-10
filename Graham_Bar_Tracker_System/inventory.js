/* ===============================
   Selectors & State
================================ */
const inventoryBody = document.getElementById("inventoryBody");
const addItemModal = document.getElementById("addItemModal");
const editModal = document.getElementById("editModal");
const addItemForm = document.getElementById("addItemForm");
const editItemForm = document.getElementById("editItemForm");

/* ===============================
   Modal Logic
================================ */

// Open Edit Modal & Fetch History
async function openEditModal(item) {
    // 1. Map Database values to Form Fields
    document.getElementById("editIndex").value = item.InventoryID;
    document.getElementById("editName").value = item.ItemName;
    document.getElementById("editStock").value = item.CurrentStock;
    document.getElementById("editUnit").value = item.Unit;
    document.getElementById("editPrice").value = item.CurrentPrice;

    // 2. Fetch the Price History for this specific item from the same PHP file
    await fetchPriceHistory(item.InventoryID);

    editModal.style.display = "block";
}

// Helper to get history using the 'fetch_history' action
async function fetchPriceHistory(inventoryID) {
    const historyTableBody = document.getElementById("modalHistoryBody");
    historyTableBody.innerHTML = "<tr><td colspan='2' style='text-align:center;'>Loading...</td></tr>";

    try {
        // Calling inventory.php with the action parameter
        const response = await fetch(`inventory.php?action=fetch_history&id=${inventoryID}`);
        const historyData = await response.json();
        
        historyTableBody.innerHTML = ""; 
        
        if (historyData.length === 0) {
            historyTableBody.innerHTML = "<tr><td colspan='2' style='text-align:center;'>No price records found.</td></tr>";
            return;
        }

        historyData.forEach(log => {
            const hRow = document.createElement("tr");
            hRow.innerHTML = `
                <td>${log.ChangedDate}</td>
                <td style="font-weight: 700;">₱${parseFloat(log.NewPrice).toFixed(2)}</td>
            `;
            historyTableBody.appendChild(hRow);
        });
    } catch (e) {
        historyTableBody.innerHTML = "<tr><td colspan='2' style='color:red; text-align:center;'>Error loading history.</td></tr>";
    }
}

/* ===============================
   Form Submissions (Database Actions)
================================ */

// Handle Save Changes (Update)
editItemForm.onsubmit = async (e) => {
    e.preventDefault();
    
    const data = {
        inventoryID: document.getElementById("editIndex").value,
        name: document.getElementById("editName").value,
        stock: document.getElementById("editStock").value,
        unit: document.getElementById("editUnit").value,
        price: document.getElementById("editPrice").value
    };

    try {
        // Pointing to inventory.php?action=update
        const response = await fetch('inventory.php?action=update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        if (result.success) {
            location.reload(); 
        } else {
            alert("Error updating item.");
        }
    } catch (error) {
        console.error("Save failed:", error);
    }
};

// Handle Add New Item
addItemForm.onsubmit = async (e) => {
    e.preventDefault();

    const data = {
        name: document.getElementById("newName").value,
        stock: document.getElementById("newStock").value,
        unit: document.getElementById("newUnit").value,
        price: document.getElementById("newPrice").value
    };

    try {
        // Pointing to inventory.php?action=add
        const response = await fetch('inventory.php?action=add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const result = await response.json();
        if (result.success) {
            location.reload();
        } else {
            alert("Error adding item.");
        }
    } catch (error) {
        console.error("Add failed:", error);
    }
};

// Handle Delete
document.getElementById("deleteBtn").onclick = async () => {
    const id = document.getElementById("editIndex").value;
    const name = document.getElementById("editName").value;

    if (confirm(`Are you sure you want to delete "${name}"? This will remove all history.`)) {
        try {
            // Pointing to inventory.php?action=delete
            const response = await fetch(`inventory.php?action=delete&id=${id}`);
            const result = await response.json();
            if (result.success) {
                location.reload();
            } else {
                alert("Delete failed.");
            }
        } catch (error) {
            console.error("Error:", error);
        }
    }
};

/* ===============================
   Global Helpers
================================ */
function closeAllModals() {
    addItemModal.style.display = "none";
    editModal.style.display = "none";
}

document.getElementById("openAddModal").onclick = () => addItemModal.style.display = "block";
document.getElementById("closeAddModal").onclick = closeAllModals;
document.getElementById("closeEditModal").onclick = closeAllModals;

// Close modal if user clicks outside the modal content
window.onclick = (e) => { 
    if (e.target.classList.contains('modal')) closeAllModals(); 
};