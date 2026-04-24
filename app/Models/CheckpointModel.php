<?php
namespace App\Models;
use CodeIgniter\Model;

class CheckpointModel extends Model {
    protected $table = 'checkpoints';
    protected $primaryKey = 'id';
    protected $allowedFields = ['route_id', 'name', 'description', 'order_index'];
    protected $useTimestamps = false;

    public function getOrderedByRoute(int $routeId) {
        return $this->where('route_id', $routeId)->orderBy('order_index', 'ASC')->findAll();
    }

    public function swapOrder(int $id1, int $id2) {
        $cp1 = $this->find($id1);
        $cp2 = $this->find($id2);
        $this->update($id1, ['order_index' => $cp2['order_index']]);
        $this->update($id2, ['order_index' => $cp1['order_index']]);
    }
}