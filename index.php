<?php
$serverName = "localhost";
$dbName = "dbphp";
$username = "sa-teste";
$password = "root";

$conn = new PDO("sqlsrv:Server=$serverName;Database=$dbName",$username,$password);
$stmt = $conn->prepare("SELECT * FROM tbl_user ORDER BY nome");
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
