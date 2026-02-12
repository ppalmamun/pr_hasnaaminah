<?php
$koneksi = mysqli_connect("localhost", "root", "", "pr_hasnaaminah");

if (!$koneksi) {
    die("Koneksi database gagal");
}
