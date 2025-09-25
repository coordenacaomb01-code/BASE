<?php
// Redirecionamento simples e direto para evitar loops
if (!isset($_SERVER['REQUEST_URI']) || $_SERVER['REQUEST_URI'] === '/Sistema/' || $_SERVER['REQUEST_URI'] === '/Sistema') {
    header('Location: /Sistema/public/');
    exit;
}
?>