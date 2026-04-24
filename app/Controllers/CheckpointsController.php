<?php
namespace App\Controllers;
use App\Models\CheckpointModel;
use App\Models\RouteModel;

class CheckpointsController extends BaseController {
    public function index($routeId) {
        $route = (new RouteModel())->where('id', $routeId)->where('user_id', session()->get('user_id'))->first();
        if (!$route) throw new \CodeIgniter\Exceptions\PageNotFoundException();
        
        $checkpoints = (new CheckpointModel())->where('route_id', $routeId)->orderBy('order_index', 'ASC')->findAll();
        
        // 👇 Dodajemy zadania do każdego punktu
        foreach ($checkpoints as &$cp) {
            $cp['tasks'] = (new \App\Models\TaskModel())->where('checkpoint_id', $cp['id'])->findAll();
        }

        return view('checkpoints/index', [
            'route' => $route,
            'checkpoints' => $checkpoints
        ]);
    }

    public function store($routeId) {
        if (!$this->validate(['name' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $model = new CheckpointModel();
        $max = $model->where('route_id', $routeId)->selectMax('order_index')->get()->getRow()->order_index ?? 0;
        $model->insert([
            'route_id' => $routeId,
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'order_index' => $max + 1
        ]);
        return redirect()->to("/routes/$routeId/checkpoints")->with('success', 'Punkt dodany');
    }

    public function moveUp($id) {
        $model = new CheckpointModel(); $cp = $model->find($id);
        $prev = $model->where('route_id', $cp['route_id'])->where('order_index <', $cp['order_index'])->orderBy('order_index', 'DESC')->first();
        if ($prev) $model->swapOrder($cp['id'], $prev['id']);
        return redirect()->back();
    }

    public function moveDown($id) {
        $model = new CheckpointModel(); $cp = $model->find($id);
        $next = $model->where('route_id', $cp['route_id'])->where('order_index >', $cp['order_index'])->orderBy('order_index', 'ASC')->first();
        if ($next) $model->swapOrder($cp['id'], $next['id']);
        return redirect()->back();
    }
}