/**
 * Faspay Payment Success Callback Simulator
 * This script creates a UI for testing Faspay payment callbacks
 */

document.addEventListener('DOMContentLoaded', function() {
  // Create the UI when the document is loaded
  createUI();
  
  // Add event listener to the button once the UI is created
  document.getElementById('simulate-button').addEventListener('click', handleSimulateButtonClick);
});

/**
 * Creates the UI container for the simulator
 */
function createUI() {
  const container = document.createElement('div');
  container.className = 'container';
  container.style.maxWidth = '800px';
  container.style.margin = '30px auto';
  container.style.padding = '20px';
  container.style.backgroundColor = '#fff';
  container.style.borderRadius = '5px';
  container.style.boxShadow = '0 0 10px rgba(0, 0, 0, 0.1)';
  
  container.innerHTML = `
    <div class="form-container">
      <div class="form-group" style="margin-bottom: 15px;">
        <label for="bill-no" style="display: block; margin-bottom: 5px; font-weight: bold;">Bill Number:</label>
        <input type="text" id="bill-no" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" placeholder="e.g. INV-12345">
      </div>
      
      <div class="form-group" style="margin-bottom: 15px;">
        <label for="trx-id" style="display: block; margin-bottom: 5px; font-weight: bold;">Transaction ID (optional):</label>
        <input type="text" id="trx-id" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" placeholder="e.g. TRX-67890 (will be random if empty)">
      </div>
      
      <div class="form-group" style="margin-bottom: 15px;">
        <label for="amount" style="display: block; margin-bottom: 5px; font-weight: bold;">Amount:</label>
        <input type="number" id="amount" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" placeholder="e.g. 100000">
      </div>
      
      <button id="simulate-button" style="background-color: #4e73df; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold;">
        Simulate Payment Success
      </button>
    </div>
    
    <div id="result-container" style="margin-top: 20px; padding: 15px; border-radius: 4px; display: none;">
    </div>
  `;
  
  // Insert the container before the footer
  const footer = document.querySelector('.footer');
  document.body.insertBefore(container, footer);
}

/**
 * Handles the click event for the simulate button
 */
function handleSimulateButtonClick() {
  const billNo = document.getElementById('bill-no').value.trim();
  const transactionId = document.getElementById('trx-id').value.trim() || generateRandomTrxId();
  const amount = document.getElementById('amount').value.trim();
  
  // Validate input fields
  if (!billNo) {
    showResult('Please enter a Bill Number', 'error');
    return;
  }
  
  if (!amount || isNaN(amount) || amount <= 0) {
    showResult('Please enter a valid Amount', 'error');
    return;
  }
  
  // Show processing message
  showResult('Processing payment simulation...', 'info');
  
  // Simulate Faspay callback
  simulateFaspayCallback(billNo, transactionId, amount);
}

/**
 * Generates a random transaction ID
 * @returns {string} Random transaction ID
 */
function generateRandomTrxId() {
  const randomPart = Math.random().toString(36).substring(2, 10).toUpperCase();
  return `TRX-${randomPart}`;
}

/**
 * Simulates a Faspay payment callback
 * @param {string} billNo - The bill number
 * @param {string} trxId - The transaction ID
 * @param {string} amount - The payment amount
 */
function simulateFaspayCallback(billNo, trxId, amount) {
  // First try our simpler test endpoint, which is more reliable
  showResult('Testing payment status update...', 'info');
  
  // Use the test API endpoint first
  fetch('/api/test-callback', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({
      bill_no: billNo,
      trx_id: trxId,
      payment_status_code: '2', // 2 means success in Faspay
      amount: amount
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.status === 'success') {
      showResult(`
        Payment simulation successful!
        
        Transaction ${billNo} has been updated to "paid" status.
        IMEI ${data.imei_number} status is now "paid".
        
        Please verify the status by checking the IMEI on the home page.
      `, 'success');
      
      // Add a "Check Status" button that redirects to home page
      addCheckStatusButton();
    } else {
      showResult(`Error: ${data.message}`, 'error');
      
      // If our test endpoint fails, try the actual Faspay callback as fallback
      fallbackToFaspayCallback(billNo, trxId, amount);
    }
  })
  .catch(error => {
    showResult(`Error with test endpoint: ${error.message}. Trying the standard callback...`, 'error');
    
    // Try the standard Faspay callback as fallback
    fallbackToFaspayCallback(billNo, trxId, amount);
  });
}

/**
 * Fallback to the actual Faspay callback if the test endpoint fails
 * @param {string} billNo - The bill number
 * @param {string} trxId - The transaction ID
 * @param {string} amount - The payment amount
 */
function fallbackToFaspayCallback(billNo, trxId, amount) {
  // Create callback data - Using Faspay's expected structure for callbacks
  const callbackData = {
    // Standard Faspay fields
    trx_id: trxId,
    merchant_id: "36237",
    merchant: "Buka IMEI",
    bill_no: billNo,
    payment_reff: "TEST-" + Date.now(),
    payment_date: new Date().toISOString().slice(0, 19).replace('T', ' '),
    payment_status_code: "2", // 2 means success in Faspay
    payment_status_desc: "Payment Success",
    bill_total: amount,
    payment_total: amount,
    payment_channel_uid: "402", // BCA Virtual Account code
    payment_channel: "Virtual Account",
    
    // Add response code as well for Xpress V4 format
    response_code: "00",
    response_desc: "Success"
  };

  showResult('Trying direct Faspay callback...', 'info');

  fetch('/payment/callback', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify(callbackData)
  })
  .then(response => {
    if (!response.ok) {
      throw new Error(`HTTP error! Status: ${response.status}`);
    }
    return response.text();
  })
  .then(data => {
    showResult(`Faspay callback successful!\n\nYour transaction status should now be changed to 'paid'.\n\nCheck your IMEI status on the home page.`, 'success');
    addCheckStatusButton();
  })
  .catch(error => {
    showResult(`Error with standard callback: ${error.message}\n\nPlease try again or contact your administrator.`, 'error');
  });
}

/**
 * Adds a button to check IMEI status on the home page
 */
function addCheckStatusButton() {
  const resultContainer = document.getElementById('result-container');
  
  // Check if button already exists
  if (document.getElementById('check-status-button')) {
    return;
  }
  
  const checkButton = document.createElement('button');
  checkButton.id = 'check-status-button';
  checkButton.textContent = 'Check IMEI Status';
  checkButton.style.backgroundColor = '#4e73df';
  checkButton.style.color = 'white';
  checkButton.style.border = 'none';
  checkButton.style.padding = '10px 15px';
  checkButton.style.borderRadius = '4px';
  checkButton.style.cursor = 'pointer';
  checkButton.style.marginTop = '15px';
  checkButton.style.fontWeight = 'bold';
  
  checkButton.addEventListener('click', function() {
    window.location.href = '/';
  });
  
  resultContainer.appendChild(document.createElement('br'));
  resultContainer.appendChild(checkButton);
}

/**
 * Generates a mock signature for the callback that will pass Faspay validation
 * @param {string} billNo - The bill number
 * @returns {string} The generated signature
 */
function generateSignature(billNo) {
  // Use a fixed signature that's just for testing
  // In a real scenario, this would be calculated as sha1(md5(user_id + password + bill_no + payment_status_code))
  // where payment_status_code is "2" for success
  return "test_signature";
}

/**
 * Shows the result of the callback
 * @param {string} message - The message to display
 * @param {string} type - The type of message (success, error, info)
 */
function showResult(message, type) {
  const resultContainer = document.getElementById('result-container');
  resultContainer.style.display = 'block';
  
  let bgColor, textColor;
  switch (type) {
    case 'success':
      bgColor = '#d4edda';
      textColor = '#155724';
      break;
    case 'error':
      bgColor = '#f8d7da';
      textColor = '#721c24';
      break;
    case 'info':
    default:
      bgColor = '#d1ecf1';
      textColor = '#0c5460';
      break;
  }
  
  resultContainer.style.backgroundColor = bgColor;
  resultContainer.style.color = textColor;
  resultContainer.textContent = message;
} 