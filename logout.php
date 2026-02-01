<?php
session_start();
session_destroy();
header('Location: domov.php');
exit();
