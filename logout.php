<!-- Made by Austin Phasukyued -->
<?php
session_start();
session_unset();
session_destroy();
header('Location: login.html');
exit();
?>