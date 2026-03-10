document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('salesTableBody');

    async function loadSalesData() {
        try {
            const response = await fetch('get_sales.php');
            const data = await response.json();

            // Clear the placeholder/static row
            tableBody.innerHTML = '';

            if (data.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="8">No records found.</td></tr>';
                return;
            }

            data.forEach((batch) => {
                // Formatting numbers to 2 decimal places
                const expense = parseFloat(batch.Expense).toFixed(2);
                const opExpense = parseFloat(batch.OperatingExpense).toFixed(2);
                const unitCost = parseFloat(batch.UnitCost).toFixed(2);
                const expectedSales = parseFloat(batch.ExpectedSales).toFixed(2);
                
                const row = `
                    <tr>
                        <td data-label="No.">${batch.BatchID}</td>
                        <td data-label="Date">${batch.Date}</td>
                        <td data-label="Expense">₱${expense}</td>
                        <td data-label="Operating Expense">₱${opExpense}</td>
                        <td data-label="Prod. Quantity">${batch.BatchQuantity}</td>
                        <td data-label="Unit Cost">₱${unitCost}</td>
                        <td data-label="Expected Sales">₱${expectedSales}</td>
                        <td data-label="Profit" class="profit-value">₱${batch.Profit}</td>
                    </tr>
                `;
                tableBody.innerHTML += row;
            });
        } catch (error) {
            console.error("Error fetching sales data:", error);
            tableBody.innerHTML = '<tr><td colspan="8" style="color: red;">Error: Could not parse sales data. Check console.</td></tr>';
        }
    }

    loadSalesData();
});