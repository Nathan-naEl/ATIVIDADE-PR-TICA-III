<?php
// index.php (Ponto de entrada único da aplicação)
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/routes/web.php';

// Captura a URI atual requisitada
$requestUri = $_SERVER['REQUEST_URI'];
rotear($requestUri);