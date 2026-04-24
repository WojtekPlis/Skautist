<?php
namespace App\Models;
use CodeIgniter\Model;

class TaskModel extends Model {
    protected $table            = 'tasks';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['checkpoint_id', 'name', 'points', 'verification_type', 'verification_config'];
    protected $useTimestamps    = false;
    protected $createdField     = 'created_at';
}