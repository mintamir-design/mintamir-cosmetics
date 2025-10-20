<?php
require_once 'config.php';
$message = '';
// line 6 up to line 10 - I am trying to retrive/ cath the data that has been send from the html form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phoneNumber = $_POST['number'] ?? ' ';
    $email = $_POST['email'] ?? 0;
    $mesage = $_POST['message'] ?? 'Your message...';
 // validate if there is a data in the variable
 if ($name)  {
    $stmt = $dbConnection->prepare('INSERT INTO contctmessages(name,phone_number,email, message) VALUES (?,?,?,?)');
    $stmt->bind_param('siss',$name, $phoneNumber, $email, $mesage);
    $stmt->execute();
    header('Location: index.html');
    exit;
 }else {
      $message = 'Title is required';
    }
 }
?>