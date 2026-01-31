<?php
require 'config.php';

echo "<h1>Cleaning Database...</h1>";

try {
    // TRUNCATE is faster and resets the auto-increment ID back to 1
    $pdo->exec("TRUNCATE TABLE deposits");
    echo "<h2 style='color: green;'>Success! Database has been reset.</h2>";
    echo "<p>You can now start using the application for real data.</p>";
    echo "<p><a href='index.php'>Go back to Tracker</a></p>";
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>Error</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>