<?php

require_once '../vendor/autoload.php';

use Elmostafa\Mvc\Request;
use Elmostafa\Mvc\App;

$request= new Request();
$app = new App($request);