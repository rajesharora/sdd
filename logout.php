<?php
session_start();
unset($_SESSION["userid"]);
unset($_SESSION["loginid"]);
header("Location:index.html");
?>