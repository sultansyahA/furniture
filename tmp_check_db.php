<?php
$mysqli = new mysqli('127.0.0.1', 'root', '', 'db_myfurniture');
if ($mysqli->connect_error) {
    die('DB ERROR: ' . $mysqli->connect_error);
}

$res = $mysqli->query("SELECT username, password FROM tbl_admin");
while ($row = $res->fetch_assoc()) {
    echo 'admin:' . $row['username'] . '/' . $row['password'] . PHP_EOL;
}

$res = $mysqli->query("SELECT username, password FROM tbl_pelanggan LIMIT 10");
while ($row = $res->fetch_assoc()) {
    echo 'customer:' . $row['username'] . '/' . $row['password'] . PHP_EOL;
}

$mysqli->close();
