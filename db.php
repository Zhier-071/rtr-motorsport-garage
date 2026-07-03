<?php
// ============================================================
// RTR Motorsport Garage — Oracle Database Connection
// ============================================================
// Update the credentials below with your Oracle APEX details.
// ============================================================

function getDBConnection() {
    $username          = 'YOUR_USERNAME';       // e.g. 'WKSP_RTR'
    $password          = 'YOUR_PASSWORD';       // e.g. 'MySecretPass123'
    $connection_string = 'localhost:1521/XEPDB1'; // e.g. 'myhost.oraclecloud.com:1521/XEPDB1'

    $conn = oci_connect($username, $password, $connection_string);

    if (!$conn) {
        $e = oci_error();
        die("<div style='background:#2e1a1a;color:#ef5350;padding:20px;border-radius:8px;
             font-family:monospace;margin:40px;border:1px solid #c62828;'>
             <strong>Database Connection Failed</strong><br>"
             . htmlspecialchars($e['message']) .
             "<br><br><em>Check your credentials in db.php</em></div>");
    }

    return $conn;
}
?>
