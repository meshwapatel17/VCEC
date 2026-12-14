<?php
header('Content-Type: text/plain');

foreach ([3306, 3308] as $port) {
    echo "=== TESTING PORT $port ===\n";
    try {
        $pdo = new PDO("mysql:host=127.0.0.1;port=$port;dbname=laravel", "root", "", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 2
        ]);
        echo "Connected successfully to port $port!\n";
        
        $stmt = $pdo->query("SELECT id, affiliate_id, image1, image2, image3, image4, image5 FROM app_program_affiliate_manage_home");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "manage_home rows:\n";
        print_r($rows);

        $stmt2 = $pdo->query("SELECT id, name, url_slug FROM app_program_affiliate_account");
        $accs = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        echo "accounts:\n";
        print_r($accs);

    } catch (Exception $e) {
        echo "Error on port $port: " . $e->getMessage() . "\n";
    }
}
