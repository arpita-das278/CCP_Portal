<?php
session_start();
session_unset();
session_destroy();
header("Location: l_out.html");  // Redirects to the HTML page after logout
exit();
?>