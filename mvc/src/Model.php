<?php

namespace Elmostafa\Mvc;

use PDO;

class Model{
    protected $connection;
    protected $tableName;


    public function __construct(){
        $this->connection = new PDO('mysql:host=localhost;dbname=c44','root','');

    }
}