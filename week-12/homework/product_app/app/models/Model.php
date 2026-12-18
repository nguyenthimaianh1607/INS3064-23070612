<?php
/**
 * File: app/models/Model.php
 * Description: Abstract base Model injecting the shared PDO connection.
 */

namespace App\Models;

use App\Core\Database;
use PDO;

abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
}
