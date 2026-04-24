<?php
namespace App\Models;
use CodeIgniter\Model;

class RouteModel extends Model {
    protected $table = 'routes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'name', 'description', 'status'];
    protected $useTimestamps = true;

    public function getFiltered(?string $name, ?string $status) {
        return $this->where('user_id', session()->get('user_id'))
                    ->when($name, fn($q) => $q->like('name', $name))
                    ->when($status, fn($q) => $q->where('status', $status))
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function countUserRoutes() {
        return $this->where('user_id', session()->get('user_id'))->countAllResults();
    }
}