<?php
// app/Models/DeckModel.php
namespace App\Models;
use CodeIgniter\Model;
class DeckModel extends Model {
    protected $table = 'decks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'name', 'description'];
    protected $useTimestamps = true;
}