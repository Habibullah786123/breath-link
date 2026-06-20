<?php

session_start();
if (!isset($_SESSION['hospital_id'])) {
  header("Location: admin-login.php");
  exit();
}