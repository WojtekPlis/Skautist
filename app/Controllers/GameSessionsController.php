<?php
namespace App\Controllers;
use App\Models\GameSessionModel;
use App\Models\RouteModel;
use App\Models\DeckModel;

class GameSessionsController extends BaseController {
    public function new() {
        $routes = (new RouteModel())->where('user_id', session()->get('user_id'))->where('status', 'active')->findAll();
        $decks = (new DeckModel())->where('user_id', session()->get('user_id'))->findAll();
        return view('sessions/new', compact('routes', 'decks'));
    }

    public function create() {
        if (!$this->validate([
            'name' => 'required|min_length[3]',
            'route_id' => 'required|integer',
            'deck_id' => 'required|integer',
            'cards_count' => 'required|integer|greater_than[0]',
            'start_date' => 'required|valid_date'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new GameSessionModel())->insert([
            'user_id' => session()->get('user_id'),
            'route_id' => $this->request->getPost('route_id'),
            'deck_id' => $this->request->getPost('deck_id'),
            'name' => $this->request->getPost('name'),
            'cards_count' => $this->request->getPost('cards_count'),
            'start_date' => $this->request->getPost('start_date'),
            'status' => 'scheduled'
        ]);

        return redirect()->to('/dashboard')->with('success', 'Sesja gry utworzona');
    }
}