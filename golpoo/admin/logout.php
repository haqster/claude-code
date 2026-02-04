<?php
/**
 * Golpoo Admin - Logout
 */

require_once __DIR__ . '/../config/database.php';

session_destroy();
redirect(SITE_URL . '/admin/login.php');
