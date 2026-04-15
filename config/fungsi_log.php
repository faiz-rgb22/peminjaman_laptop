<?php
function catat_log($conn, $aksi, $keterangan) {
    // Mengambil data dari session (siapa yang login)
    $id_user  = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
    $role     = isset($_SESSION['role']) ? $_SESSION['role'] : 'Unknown';
    
    $ip       = $_SERVER['REMOTE_ADDR'];
    $browser  = $_SERVER['HTTP_USER_AGENT'];
    $waktu    = date('Y-m-d H:i:s');
    $keterangan = mysqli_real_escape_string($conn, "[$role] " . $keterangan);
    
    $query = "INSERT INTO log_aktivitas (id_user, username, aksi, keterangan, ip_address, perangkat, waktu) 
              VALUES ('$id_user', '$username', '$aksi', '$keterangan', '$ip', '$browser', '$waktu')";
    
    mysqli_query($conn, $query);
}
?>