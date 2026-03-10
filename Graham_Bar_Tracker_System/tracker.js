document.addEventListener('DOMContentLoaded', () => {
  const mangoCheck = document.getElementById('mangoCheck');
  const cookiesCheck = document.getElementById('cookiesCheck');
  const mangoTubs = document.getElementById('mangoTubs');
  const cookiesTubs = document.getElementById('cookiesTubs');
  const hiddenExpense = document.getElementById('hiddenExpense');
  const batchForm = document.getElementById('batchForm');
  
  let inventoryPrices = {};

  // 1. Fetch Prices
  fetch('get_prices.php')
      .then(res => res.json())
      .then(data => { 
          inventoryPrices = data; 
          console.log("Prices Loaded From DB:", inventoryPrices); 
          updateCalculation(); // Initial run
      })
      .catch(err => console.error("Could not load prices:", err));

  // 2. Calculation Logic
  function updateCalculation() {
      let totalRaw = 0;
      
      document.querySelectorAll('.ingredient-row').forEach(row => {
          const cb = row.querySelector('.custom-check');
          const qtyInput = row.querySelector('.qty-input');
          
          if (cb.checked) {
              const name = row.querySelector('.ing-name').textContent.trim();
              const qty = parseFloat(qtyInput.value) || 0;
              
              if (inventoryPrices[name]) {
                  totalRaw += qty * inventoryPrices[name];
              } else {
                  console.warn(`Price missing for: ${name}`);
              }
          }
      });

      const mCount = parseInt(mangoTubs.value) || 0;
      const cCount = parseInt(cookiesTubs.value) || 0;
      const totalPcs = (mCount + cCount) * 18;
      
      // Update UI
      document.getElementById('displayExpense').textContent = totalRaw.toLocaleString(undefined, {minimumFractionDigits: 2});
      document.getElementById('displayPcs').textContent = totalPcs;
      
      // Update Hidden Field for PHP
      hiddenExpense.value = totalRaw.toFixed(2); 
  }

  // 3. Event Listeners
  const toggleTubs = (cb, input) => {
      input.disabled = !cb.checked;
      if (input.disabled) input.value = '';
      updateCalculation();
  };

  mangoCheck.addEventListener('change', () => toggleTubs(mangoCheck, mangoTubs));
  cookiesCheck.addEventListener('change', () => toggleTubs(cookiesCheck, cookiesTubs));

  document.querySelectorAll('.ingredient-row').forEach(row => {
      const checkbox = row.querySelector('.custom-check');
      const input = row.querySelector('.qty-input');
      checkbox.addEventListener('change', () => {
          input.disabled = !checkbox.checked;
          if (input.disabled) input.value = '';
          updateCalculation();
      });
      input.addEventListener('input', updateCalculation);
  });

  [mangoTubs, cookiesTubs].forEach(i => i.addEventListener('input', updateCalculation));

  // 4. Form Submit
  batchForm.onsubmit = function() {
      // Important: set the hidden value one last time
      updateCalculation();
      // Enable fields so PHP sees them
      mangoTubs.disabled = false;
      cookiesTubs.disabled = false;
      return true;
  };
});