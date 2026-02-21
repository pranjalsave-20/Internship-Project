<?php 
include('s_database.php');
print_r($_POST);
extract($_POST);
$sql = "INSERT INTO new_account (Username,Email,Password,Confirm_Password,Phone_Number)
VALUES ('$Username', '$Email', '$Password','$Confirm_Password','$Phone_Number')";
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
?>
