
<?php
// includes/session.php

require __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name("covid_session"); // fixed name
    session_start();
}
?>
