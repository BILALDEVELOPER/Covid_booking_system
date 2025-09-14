
<html><link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">
</html>
<?php
require_once __DIR__ . '/../includes/auth.php';
logout_user();
header('Location: /covid_booking_system/');
exit;


