<?php
require_once 'app/bootstrap.php';
$db = new Database();
$db->query("SELECT * FROM categories");
$results = $db->resultSet();
print_r($results);
