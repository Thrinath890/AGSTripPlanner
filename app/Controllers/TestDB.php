<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Database;

class TestDB extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        if ($db->connect()) {
            return "Database Connected Successfully!";
        }

        return "Database Connection Failed!";
    }
}
