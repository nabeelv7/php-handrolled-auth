<?php

$request = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

switch ($request) {
    case '/':
        $page = "/pages/home.php";
        $title = "RollAuth - Home Page";
        break;

    case "/auth/register":
        $page = "/pages/auth/register.php";
        $title = "RollAuth - Sign up";
        break;

    // api routes
    case "/api/register.post":
        require __DIR__ . "/actions/register.post.php";
        exit;

    default:
        require __DIR__ . "/pages/404.php";
        exit;
}

require __DIR__ . "/layouts/default.php";
