<?php

// ini buat tes koneksi php nya jalan atau nggak

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
</head>

<body>
    <div class="container">
        <h1>Database Connection Test</h1>
        
        <?php
        echo "<div class='test-item'>";
        echo "<strong>PHP Version:</strong> " . phpversion() . "<br>";
        echo "<strong>Server:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
        echo "<strong>Current Time:</strong> " . date('Y-m-d H:i:s');
        echo "</div>";
        
        // cek config
        echo "<h2>Test 1: Configuration File</h2>";
        if (file_exists('db_config.php')) {
            echo "<div class='success'>✓ db_config.php found</div>";
            require_once 'db_config.php';
            
            echo "<div class='info'>";
            echo "<strong>Database Settings:</strong><br>";
            echo "Host: " . DB_HOST . "<br>";
            echo "Database: " . DB_NAME . "<br>";
            echo "User: " . DB_USER . "<br>";
            echo "Password: " . (empty(DB_PASS) ? '(empty/default)' : '(set)');
            echo "</div>";
        } else {
            echo "<div class='error'>✗ db_config.php not found!</div>";
            exit;
        }
        
        // cek koneksi
        echo "<h2>Test 2: MySQL Connection</h2>";
        try {
            $testConn = new PDO(
                "mysql:host=" . DB_HOST,
                DB_USER,
                DB_PASS
            );
            echo "<div class='success'>✓ Successfully connected to MySQL server</div>";
            $testConn = null;
        } catch(PDOException $e) {
            echo "<div class='error'>✗ Cannot connect to MySQL: " . $e->getMessage() . "</div>";
            echo "<div class='info'><strong>Possible solutions:</strong><br>";
            echo "1. Make sure MySQL is running in XAMPP Control Panel<br>";
            echo "2. Check if password in db_config.php is correct (default is empty string '')<br>";
            echo "3. Try accessing phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a>";
            echo "</div>";
            exit;
        }
        
        // cek db
        echo "<h2>Test 3: Database Existence</h2>";
        try {
            $conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
                DB_USER,
                DB_PASS
            );
            echo "<div class='success'>✓ Database '" . DB_NAME . "' exists and is accessible</div>";
        } catch(PDOException $e) {
            echo "<div class='error'>✗ Database '" . DB_NAME . "' not found: " . $e->getMessage() . "</div>";
            echo "<div class='info'><strong>Solution:</strong><br>";
            echo "Run the SQL script from <code>db/create_database.sql</code> in phpMyAdmin<br>";
            echo "<a href='http://localhost/phpmyadmin' target='_blank'>Open phpMyAdmin</a>";
            echo "</div>";
            exit;
        }
        
        // ccek table db
        echo "<h2>Test 4: Table Structure</h2>";
        try {
            $stmt = $conn->query("SHOW TABLES LIKE 'bookings'");
            if ($stmt->rowCount() > 0) {
                echo "<div class='success'>✓ Table 'bookings' exists</div>";
                
                $stmt = $conn->query("DESCRIBE bookings");
                $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo "<div class='info'><strong>Table Structure:</strong><br>";
                echo "<table style='width:100%; border-collapse: collapse; margin-top: 10px;'>";
                echo "<tr style='background: #007bff; color: white;'>";
                echo "<th style='padding: 8px; text-align: left;'>Field</th>";
                echo "<th style='padding: 8px; text-align: left;'>Type</th>";
                echo "<th style='padding: 8px; text-align: left;'>Null</th>";
                echo "<th style='padding: 8px; text-align: left;'>Key</th>";
                echo "</tr>";
                foreach ($columns as $col) {
                    echo "<tr style='border-bottom: 1px solid #ddd;'>";
                    echo "<td style='padding: 8px;'>{$col['Field']}</td>";
                    echo "<td style='padding: 8px;'>{$col['Type']}</td>";
                    echo "<td style='padding: 8px;'>{$col['Null']}</td>";
                    echo "<td style='padding: 8px;'>{$col['Key']}</td>";
                    echo "</tr>";
                }
                echo "</table></div>";
            } else {
                echo "<div class='error'>✗ Table 'bookings' does not exist</div>";
                echo "<div class='info'>Run the SQL script from <code>db/create_database.sql</code></div>";
                exit;
            }
        } catch(PDOException $e) {
            echo "<div class='error'>✗ Error checking table: " . $e->getMessage() . "</div>";
            exit;
        }
        
        // tes db
        echo "<h2>Test 5: Database Operations</h2>";
        try {
            $stmt = $conn->query("SELECT COUNT(*) as total FROM bookings");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "<div class='success'>✓ Can read from database<br>";
            echo "Current number of bookings: " . $result['total'] . "</div>";
            
            echo "<div class='info'><strong>Latest 5 bookings:</strong><br>";
            $stmt = $conn->query("SELECT name, email, reservation_date, reservation_time, created_at FROM bookings ORDER BY created_at DESC LIMIT 5");
            $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($bookings) > 0) {
                echo "<table style='width:100%; border-collapse: collapse; margin-top: 10px;'>";
                echo "<tr style='background: #007bff; color: white;'>";
                echo "<th style='padding: 8px; text-align: left;'>Name</th>";
                echo "<th style='padding: 8px; text-align: left;'>Email</th>";
                echo "<th style='padding: 8px; text-align: left;'>Date</th>";
                echo "<th style='padding: 8px; text-align: left;'>Time</th>";
                echo "</tr>";
                foreach ($bookings as $booking) {
                    echo "<tr style='border-bottom: 1px solid #ddd;'>";
                    echo "<td style='padding: 8px;'>{$booking['name']}</td>";
                    echo "<td style='padding: 8px;'>{$booking['email']}</td>";
                    echo "<td style='padding: 8px;'>{$booking['reservation_date']}</td>";
                    echo "<td style='padding: 8px;'>{$booking['reservation_time']}</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "No bookings found yet. Try submitting the form on your website!";
            }
            echo "</div>";
            
        } catch(PDOException $e) {
            echo "<div class='error'>✗ Database operation failed: " . $e->getMessage() . "</div>";
            exit;
        }
        
        echo "<h2>All Tests Passed!</h2>";
        echo "<div class='success'>";
        echo "<strong>Your database is properly configured and ready to use!</strong><br><br>";
        echo "You can now:<br>";
        echo "1. Go back to your website<br>";
        echo "2. Fill out the booking form<br>";
        echo "3. Submit and see the data saved in the database<br>";
        echo "</div>";
        
        $conn = null;
        ?>
        
        <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
            <strong>Quick Links:</strong><br>
            <a href="../../index.html">← Back to Website</a> | 
            <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a> |
            <a href="test_connection.php">Refresh Test</a>
        </div>
    </div>
</body>
</html>
