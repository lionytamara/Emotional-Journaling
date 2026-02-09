<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = $data["name"];
$email = $data["email"];
$password = password_hash($data["password"], PASSWORD_DEFAULT);

/* cek email */
$cek = $conn->prepare("SELECT id FROM users WHERE email=?");
$cek->bind_param("s",$email);
$cek->execute();
$cek->store_result();

if($cek->num_rows > 0){
    echo json_encode(["success"=>false,"message"=>"Email sudah terdaftar"]);
    exit;
}

/* insert */
$stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
$stmt->bind_param("sss",$name,$email,$password);
$stmt->execute();

echo json_encode(["success"=>true]);
