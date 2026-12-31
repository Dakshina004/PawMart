<?php

// =========================================
// PAWMART PAYMENT CONFIGURATION
// =========================================


// =========================================
// ESEWA
// =========================================

// Test merchant code
define("ESEWA_PRODUCT_CODE", "EPAYTEST");

// Test secret key
define(
    "ESEWA_SECRET_KEY",
    "8gBm/:&EnhH.1/q"
);

// eSewa test payment URL
define(
    "ESEWA_PAYMENT_URL",
    "https://rc-epay.esewa.com.np/api/epay/main/v2/form"
);


// =========================================
// KHALTI
// =========================================

// Khalti sandbox API
define(
    "KHALTI_API_URL",
    "https://dev.khalti.com/api/v2"
);


// IMPORTANT:
// Put your Khalti sandbox secret key here
define(
    "KHALTI_SECRET_KEY",
    "YOUR_KHALTI_SECRET_KEY"
);

?>