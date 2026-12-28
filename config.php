<?php
// Change these 5 values
const DB_HOST = 'localhost';
const DB_NAME = 'new-year';
const DB_USER = 'root';
const DB_PASS = '';
const ADMIN_PASS = 'admin@1234';

function db() {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("SET time_zone = '+05:30'");
    return $pdo;
}
