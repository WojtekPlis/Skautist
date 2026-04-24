<?php
namespace App\Controllers;
use App\Models\RouteModel;

class RoutesController extends BaseController {
    public function index() {
        $name = $this->request->getGet('name');
        $status = $this->request->getGet('status');
        return view('routes/index', [
            'routes' => (new RouteModel())->getFiltered($name, $status),
            'filters' => compact('name', 'status')
        ]);
    }

    public function new() {
        return view('routes/form', ['route' => null, 'statuses' => ['draft','active','archived']]);
    }

    public function create() {
        if (!$this->validate(['name' => 'required|min_length[3]', 'status' => 'required|in_list[draft,active,archived]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        (new RouteModel())->insert([
            'user_id' => session()->get('user_id'),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status')
        ]);
        return redirect()->to('/routes')->with('success', 'Trasa dodana');
    }

    public function edit($id) {
        $route = (new RouteModel())->where('id', $id)->where('user_id', session()->get('user_id'))->first();
        if (!$route) throw new \CodeIgniter\Exceptions\PageNotFoundException();
        return view('routes/form', ['route' => $route, 'statuses' => ['draft','active','archived']]);
    }

    public function update($id) {
        $model = new RouteModel();
        if (!$model->where('id', $id)->where('user_id', session()->get('user_id'))->first()) {
            throw new \Exception('Brak uprawnień');
        }
        if (!$this->validate(['name' => 'required|min_length[3]', 'status' => 'required|in_list[draft,active,archived]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $model->update($id, $this->request->getPost(['name','description','status']));
        return redirect()->to('/routes')->with('success', 'Trasa zaktualizowana');
    }
}