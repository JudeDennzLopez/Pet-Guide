<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'Lopezdb');

try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if ($db->connect_error) {
        throw new Exception("Connection failed: " . $db->connect_error);
    }

    echo "<h4 style='color: green;'>Database has successfully connected.</h4>";
} catch (Exception $e) {
    echo 'An error occurred.<br>';
    echo 'Message: ' . $e->getMessage() . '<br>';
    echo 'The system is busy, please try again.';
}
?>
