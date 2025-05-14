/**
 * This script automatically redirects from Faspay success page to your website
 * Save this script to your public/js directory
 */

// Function to check if we're on the Faspay success page
function isOnFaspaySuccessPage() {
    return window.location.href.includes('xpress-sandbox.faspay.co.id/v4/payment/status/success') ||
           window.location.href.includes('xpress.faspay.co.id/v4/payment/status/success');
}

// Function to extract the IMEI number from the page
function extractImeiFromPage() {
    const pageContent = document.body.innerText;
    const imeiMatch = pageContent.match(/Registrasi IMEI (\d{15,16})/);
    return imeiMatch ? imeiMatch[1] : null;
}

// Function to create and insert an iframe to our auto-redirect page
function insertRedirectIframe() {
    // Create invisible iframe
    const iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.bottom = '10px';
    iframe.style.right = '10px';
    iframe.style.width = '300px';
    iframe.style.height = '100px';
    iframe.style.border = '1px solid #ccc';
    iframe.style.borderRadius = '4px';
    iframe.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
    iframe.style.zIndex = '9999';
    
    // Set iframe source to our auto-redirect page
    const imei = extractImeiFromPage();
    let redirectUrl = 'https://bukaimei.com/payment/auto-redirect';
    if (imei) {
        redirectUrl += '?imei=' + imei;
    }
    iframe.src = redirectUrl;
    
    // Add to body
    document.body.appendChild(iframe);
    
    // Add a visible notification about the redirection
    const notification = document.createElement('div');
    notification.style.position = 'fixed';
    notification.style.bottom = '120px';
    notification.style.right = '10px';
    notification.style.width = '300px';
    notification.style.padding = '15px';
    notification.style.backgroundColor = '#4e73df';
    notification.style.color = '#fff';
    notification.style.fontFamily = 'Arial, sans-serif';
    notification.style.fontSize = '14px';
    notification.style.borderRadius = '4px';
    notification.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
    notification.style.zIndex = '9999';
    notification.style.textAlign = 'center';
    notification.innerHTML = 'Anda akan segera dialihkan ke Buka IMEI...';
    
    document.body.appendChild(notification);
}

// Wait for page to fully load before checking
window.addEventListener('load', function() {
    if (isOnFaspaySuccessPage()) {
        // Wait a bit to ensure page has fully rendered
        setTimeout(insertRedirectIframe, 1000);
    }
}); 