<?php
require __DIR__ . '/../vendor/autoload.php';

use App\First;
use App\Second;

$app = new App\First\Table();
$app->run();

$table  = new App\Second\Table();
$table->rows = 5;
$table->message();
