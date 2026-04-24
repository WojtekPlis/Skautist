<?php
namespace App\Controllers\Api;
use App\Controllers\BaseController;
use App\Models\RouteModel;
use App\Models\CheckpointModel;

class RoutesController extends BaseController {
    public function index() {
        $data = (new RouteModel())->where('status', 'active')->findAll();
        return $this->response->setJSON(['success' => true, 'data' => $data]);
    }

    public function show($id) {
        $route = (new RouteModel())->find($id);
        if (!$route) return $this->response->setJSON(['error' => 'Not found'])->setStatusCode(404);
        $route['checkpoints'] = (new CheckpointModel())->where('route_id', $id)->orderBy('order_index', 'ASC')->findAll();
        return $this->response->setJSON(['success' => true, 'data' => $route]);
    }

    public function create() {
        $json = $this->request->getJSON(true);
        if (!$this->validateData($json, ['name' => 'required|min_length[3]', 'status' => 'in_list[draft,active,archived]'])) {
            return $this->response->setJSON(['errors' => $this->validator->getErrors()])->setStatusCode(422);
        }
        $id = (new RouteModel())->insert($json);
        return $this->response->setJSON(['success' => true, 'id' => $id, 'message' => 'Created'])->setStatusCode(201);
    }
}