<?php
// 1. Fampifandraisana amin'ny Database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "web_tech_mada";

$conn = new mysqli($host, $user, $pass, $dbname);

// Fanamarinana ny fifandraisana
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Rehefa misy mandefa formulaire (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Raisina ny vaovao avy amin'ny HTML (fiarovana amin'ny SQL Injection)
    $anarana = $conn->real_escape_string($_POST['anarana']);
    $finday  = $conn->real_escape_string($_POST['finday']);
    $type    = $conn->real_escape_string($_POST['type']);
    $daty    = $conn->real_escape_string($_POST['daty']);
    $plan    = $conn->real_escape_string($_POST['plan']);
    $details = $conn->real_escape_string($_POST['details']);

    // 3. Fampidirana ao amin'ny Database
    // Hamarino tsara fa mitovy amin'ny anaran'ny columns ao amin'ny SQL-nao ireto
    $sql = "INSERT INTO commandes (anarana, finday, karazana_site, daty_tiana, tolotra, mombamomba) 
            VALUES ('$anarana', '$finday', '$type', '$daty', '$plan', '$details')";

   if ($conn->query($sql) === TRUE) {
    // Fomba faharoa amin'ny alalan'ny JavaScript raha tsy mety ilay header
    echo "<script>window.location.href='fisaorana.html';</script>";
    exit();
}
    } else {
        // Raha misy fahadisoana dia hita eto
        echo "Hadisoana teo am-pampidirana: " . $conn->error;
    }


$conn->close();
?>