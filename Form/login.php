<?php

include 'config.php';
session_start();

if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));

   $select = mysqli_query($conn, "SELECT * FROM `user_form` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      $_SESSION['user_id'] = $row['id'];
      header('location:home.php');
   }else{
      $message[] = 'incorrect email or password!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- internal css -->
   <style>
      body {
         font-family: Arial, sans-serif;
         background-color: #f2f2f2;
         display: flex;
         justify-content: center;
         align-items: center;
         height: 100vh;
         margin: 0;
      }

      .form-container {
         background-color: #fff;
         padding: 30px;
         box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
         border-radius: 8px;
         width: 100%;
         max-width: 400px;
      }

      .form-container h3 {
         text-align: center;
         margin-bottom: 20px;
         color: #333;
      }

      .form-container .box {
         width: 100%;
         padding: 10px;
         margin: 10px 0;
         border: 1px solid #ccc;
         border-radius: 5px;
      }

      .form-container .btn {
         width: 100%;
         padding: 10px;
         border: none;
         background-color: #5cb85c;
         color: white;
         border-radius: 5px;
         cursor: pointer;
         margin-top: 10px;
      }

      .form-container .btn:hover {
         background-color: #4cae4c;
      }

      .form-container p {
         text-align: center;
         margin-top: 20px;
      }

      .form-container p a {
         color: #5cb85c;
         text-decoration: none;
      }

      .form-container p a:hover {
         text-decoration: underline;
      }

      .message {
         background-color: #f2dede;
         color: #a94442;
         padding: 10px;
         margin-bottom: 10px;
         border: 1px solid #ebccd1;
         border-radius: 5px;
      }
   </style>

</head>
<body>
   
<div class="form-container">

   <form action="" method="post" enctype="multipart/form-data">
      <h3>login now</h3>
      <?php
      if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>
      <input type="email" name="email" placeholder="enter email" class="box" required>
      <input type="password" name="password" placeholder="enter password" class="box" required>
      <input type="submit" name="submit" value="login now" class="btn">
      <p>don't have an account? <a href="register.php">register now</a></p>
   </form>

</div>

</body>
</html>
