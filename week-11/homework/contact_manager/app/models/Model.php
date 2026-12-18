<?php
/**
 * File: app/models/Model.php
 * Description: Abstract base Model class providing a shared PDO connection
 *              from the Database Singleton to all child models.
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
