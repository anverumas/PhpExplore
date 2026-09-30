<?php

use App\Conterollers\PublicController;
use App\Router;

Router::addRoute('/', [PublicController::class, 'index']);
Router::addRoute('/us.php', [PublicController::class, 'us']);