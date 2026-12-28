<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();   // anyone not logged in is sent to the login page
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';