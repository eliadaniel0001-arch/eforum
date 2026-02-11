<?php
session_start();
session_destroy(); // Futa kila kitu
header("Location: ../login.html"); // Mrudishe login
exit;
?>