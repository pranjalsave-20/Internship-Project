<?php
session_start();
session_unset();
session_destroy();
echo "<br> Logged out Sucessfully !";
?>
