<?php
session_start();

// destroy the session
session_destroy();


header('Location: /14_sessions.php');
?>