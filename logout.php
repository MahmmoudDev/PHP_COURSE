<?php
session_start();
if (!empty($_SESSION['userData'])) {
    session_destroy();
    header("LOCATION: test.php");
}
