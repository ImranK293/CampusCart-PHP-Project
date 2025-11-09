<?php
session_start();
include 'db_connect.php';

// ১. ইউজার লগইন করা আছে কিনা চেক করুন
if (!isset($_SESSION['user_id'])) {
  // লগইন করা না থাকলে, লগইন পেজে পাঠান
  header("Location: login.php");
  exit();
}

// ২. ফর্ম থেকে ডাটা নিন
if (isset($_POST['product_id'])) {
  $user_id = $_SESSION['user_id'];
  $product_id = $_POST['product_id'];

  // ৩. ডাটাবেসে INSERT করুন
  // (আপাতত সহজ রাখছি, আপনি চাইলে চেক করতে পারেন প্রোডাক্টটি আগে থেকেই কার্টে আছে কিনা)
  $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)";
  
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ii", $user_id, $product_id);

  if ($stmt->execute()) {
    // সফলভাবে কার্টে যোগ হলে, হোম পেজে ফেরত যান
    header("Location: index.php");
    exit();
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }

  $stmt->close();
  $conn->close();
} else {
  // কোনো প্রোডাক্ট আইডি না পাওয়া গেলে
  echo "No product selected.";
  header("Location: index.php");
  exit();
}
?>