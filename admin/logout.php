<?php
require_once('../scripts/auth.php');
logoutAdmin();
header('Location: index.php');
exit;
