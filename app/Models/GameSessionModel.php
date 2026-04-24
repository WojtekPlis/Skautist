<?php
namespace App\Models;
use CodeIgniter\Model;

class GameSessionModel extends Model {
    protected $table = 'game_sessions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'route_id', 'deck_id', 'name', 'cards_count', 'start_date', 'status'];
    protected $useTimestamps = true;

    public function getActiveSessionsCount() {
        return $this->where('user_id', session()->get('user_id'))->where('status', 'scheduled')->countAllResults();
    }
}