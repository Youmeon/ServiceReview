<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;
use App\Models\ReviewModel;
use App\Controllers\ReviewController;

$connect = new Database();
$model = new ReviewModel($connect);

$controller = new ReviewController($model);
$controller->run();
