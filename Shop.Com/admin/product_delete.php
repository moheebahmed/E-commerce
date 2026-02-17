<?php
session_start();
include('./inc/function.php');
$conn = db_connection();
productDeleteQuery();

