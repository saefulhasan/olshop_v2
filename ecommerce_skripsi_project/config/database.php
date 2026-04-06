<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecommerce_skripsi";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Koneksi database gagal");
}

// Fungsi untuk generate ID 4 karakter alphanumeric
function generateId($table, $column) {
    global $conn;
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $maxAttempts = 100;
    $attempt = 0;
    
    while($attempt < $maxAttempts) {
        $id = '';
        for ($i = 0; $i < 4; $i++) {
            $id .= $characters[array_rand(str_split($characters))];
        }
        
        // Cek apakah ID sudah ada di database
        $check_query = "SELECT COUNT(*) as cnt FROM " . $conn->real_escape_string($table) . " WHERE " . $conn->real_escape_string($column) . " = '" . $conn->real_escape_string($id) . "'";
        $result = $conn->query($check_query);
        
        if($result) {
            $row = $result->fetch_assoc();
            if($row['cnt'] == 0) {
                return $id;
            }
        }
        $attempt++;
    }
    
    // Jika gagal, gunakan timestamp + random
    return strtoupper(substr(md5(time() . rand()), 0, 4));
}

?>