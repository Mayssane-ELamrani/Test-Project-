<?php

echo "Bonjour " . $_GET['user']; // XSS possible

$page = $_GET['page'];
include($page); // faille grave

?>
