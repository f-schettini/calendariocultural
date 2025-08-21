<?php
header('Content-Type: application/json');

echo json_encode([
    'REQUEST_URI' => $_SERVER['REQUEST_URI'],
    'REQUEST_METHOD' => $_SERVER['REQUEST_METHOD'],
    'SCRIPT_NAME' => $_SERVER['SCRIPT_NAME'],
    'PATH_INFO' => $_SERVER['PATH_INFO'] ?? 'not set',
    'QUERY_STRING' => $_SERVER['QUERY_STRING'] ?? 'not set',
    'parsed_url' => parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
    'after_regex_1' => preg_replace('#^/calendario-cultural/api#', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)),
    'after_regex_2' => preg_replace('#^/public#', '', preg_replace('#^/calendario-cultural/api#', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))
], JSON_PRETTY_PRINT);