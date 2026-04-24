<?php
namespace App\Controllers;
use App\Models\DeckModel;
use App\Models\CardModel;

class DecksController extends BaseController {
    public function index() {
        $decks = (new DeckModel())->where('user_id', session()->get('user_id'))->findAll();
        foreach ($decks as &$d) {
            $d['cards_count'] = (new CardModel())->where('deck_id', $d['id'])->countAllResults();
        }
        return view('decks/index', ['decks' => $decks]);
    }

    public function create() {
        if (!$this->validate(['name' => 'required|min_length[3]'])) 
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        
        (new DeckModel())->insert([
            'user_id' => session()->get('user_id'),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ]);
        return redirect()->to('/decks')->with('success', 'Talia dodana');
    }

    public function cards($deckId) {
        $deck = (new DeckModel())->where('id', $deckId)->where('user_id', session()->get('user_id'))->first();
        if (!$deck) throw new \CodeIgniter\Exceptions\PageNotFoundException();
        $cards = (new CardModel())->where('deck_id', $deckId)->findAll();
        return view('decks/cards', compact('deck', 'cards'));
    }

    public function addCard($deckId) {
        if (!$this->validate(['title' => 'required', 'duration_seconds' => 'required|integer'])) 
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        
        (new CardModel())->insert([
            'deck_id' => $deckId,
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'duration_seconds' => $this->request->getPost('duration_seconds')
        ]);
        return redirect()->to("/decks/$deckId/cards")->with('success', 'Karta dodana');
    }

    public function deleteCard($cardId) {
        // Potwierdzenie przez POST (ukryte pole w widoku)
        $card = (new CardModel())->find($cardId);
        if ($card && (new DeckModel())->where('id', $card['deck_id'])->where('user_id', session()->get('user_id'))->first()) {
            (new CardModel())->delete($cardId);
        }
        return redirect()->back()->with('success', 'Karta usunięta');
    }
}