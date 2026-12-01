<?php
// Cierra la sesión y regresa al login
require_once __DIR__ . '/includes/sesion.php';

$_SESSION = [];
session_destroy();

redirigir('login.php');
