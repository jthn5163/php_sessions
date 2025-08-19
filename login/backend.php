<?php

header("Content-type: application/json");
session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

  $email = $_POST['email'];
  $password = $_POST['password'];

  if ($email === "jithin@gmail.com" && $password === "12345") {

    $_SESSION['user_id'] = 1;
    $_SESSION['email'] = $email;

    $response = [
      "success" => true,
      "message" => "Login successful",
    ];
  }else{

    $response = [
      "success" => false,
      "message" => "Error",
    ];

  }
  echo json_encode($response);
};