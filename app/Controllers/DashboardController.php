<?php
namespace App\Controllers;
use App\Models\RouteModel;
use App\Models\DeckModel;
use App\Models\GameSessionModel;

class DashboardController extends BaseController {
    public function index() {
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        return view('dashboard', [
            'routesCount'   => (new RouteModel())->where('user_id', $userId)->countAllResults(),
            'decksCount'    => (new DeckModel())->where('user_id', $userId)->countAllResults(),
            'sessionsCount' => (new GameSessionModel())->where('user_id', $userId)->where('status', 'scheduled')->countAllResults(),
            'upcomingSessions' => $db->table('game_sessions')
                ->select('game_sessions.*, routes.name as route_name')
                ->join('routes', 'routes.id = game_sessions.route_id', 'left')
                ->where('game_sessions.user_id', $userId)
                ->where('game_sessions.status', 'scheduled')
                ->orderBy('start_date', 'ASC')
                ->limit(5)
                ->get()->getResultArray()
        ]);
    }
}