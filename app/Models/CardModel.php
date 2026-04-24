<?php
// app/Models/CardModel.php
namespace App\Models;
use CodeIgniter\Model;
class CardModel extends Model {
    protected $table = 'cards';
    protected $primaryKey = 'id';
    protected $allowedFields = ['deck_id', 'title', 'content', 'duration_seconds'];
    protected $useTimestamps = true;
}