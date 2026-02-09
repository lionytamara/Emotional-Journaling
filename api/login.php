<?php
session_start();
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"];
$password = $data["password"];

$stmt = $conn->prepare("SELECT id,name,password FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo json_encode(["success"=>false,"message"=>"User tidak ditemukan"]);
    exit;
}

$user = $result->fetch_assoc();

if(!password_verify($password,$user["password"])){
    echo json_encode(["success"=>false,"message"=>"Password salah"]);
    exit;
}

/* login sukses */
$_SESSION["user_id"] = $user["id"];
$_SESSION["name"] = $user["name"];

echo json_encode(["success"=>true,"name"=>$user["name"]]);
