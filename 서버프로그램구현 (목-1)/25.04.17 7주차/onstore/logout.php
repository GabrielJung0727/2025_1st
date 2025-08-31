<?php 
session_start();
session_unset();
//세션값을 비운다.
session_destroy();
//세션값을 지운다.
header("Location: index.php");
?>