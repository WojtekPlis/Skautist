<?php
namespace App\Controllers;
use App\Models\TaskModel;

class TasksController extends BaseController {
    public function create($checkpointId) {
        $type = $this->request->getPost('verification_type') ?? 'qr';

        $rules = [
            'name'              => 'required|min_length[3]',
            'points'            => 'required|integer|greater_than[0]',
            'verification_type' => 'required|in_list[qr,quiz,photo,gps]'
        ];

        if ($type === 'quiz') {
            $rules['quiz_question'] = 'required';
            $rules['quiz_answer']   = 'required';
        } elseif ($type === 'gps') {
            $rules['gps_lat'] = 'required|numeric';
            $rules['gps_lng'] = 'required|numeric';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $config = [];
        if ($type === 'quiz') {
            $config = [
                'question' => $this->request->getPost('quiz_question'),
                'answer'   => $this->request->getPost('quiz_answer')
            ];
        } elseif ($type === 'gps') {
            $config = [
                'lat' => (float)$this->request->getPost('gps_lat'),
                'lng' => (float)$this->request->getPost('gps_lng')
            ];
        }

        (new TaskModel())->insert([
            'checkpoint_id'       => (int)$checkpointId,
            'name'                => $this->request->getPost('name'),
            'points'              => (int)$this->request->getPost('points'),
            'verification_type'   => $type,
            'verification_config' => json_encode($config)
        ]);

        return redirect()->back()->with('success', 'Zadanie dodane pomyślnie');
    }
}