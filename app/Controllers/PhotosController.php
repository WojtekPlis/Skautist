<?php
namespace App\Controllers;
use App\Models\PhotoModel;

class PhotosController extends BaseController {
public function upload() {
    $file = $this->request->getFile('photo');

    // 1. Sprawdź czy plik dotarł
    if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
        return redirect()->back()->with('error', 'Nie wybrano pliku.');
    }

    if ($file->getError() !== UPLOAD_ERR_OK) {
        return redirect()->back()->with('error', 'Błąd uploadu: ' . $file->getErrorString());
    }

    // 2. Sprawdź typ MIME (CI4 nie ma isImage())
    $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
    $fileMime = $file->getMimeType();
    
    if (!in_array($fileMime, $allowedMimes)) {
        return redirect()->back()->with('error', 'Dozwolone tylko pliki JPG/PNG (typ: ' . $fileMime . ').');
    }

    // 3. Sprawdź rozmiar (bezpieczne rzutowanie)
    $fileSize = (int)$file->getSize();
    if ($fileSize > 2 * 1024 * 1024) {
        return redirect()->back()->with('error', 'Plik za duży (max 2MB, aktualny: ' . round($fileSize/1024/1024, 2) . 'MB).');
    }

    // 4. Zapisz plik
    $newName = $file->getRandomName();
    $uploadPath = FCPATH . 'uploads';

    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }

    if ($file->move($uploadPath, $newName)) {
        (new \App\Models\PhotoModel())->insert([
            'user_id'       => session()->get('user_id'),
            'filename'      => $newName,
            'original_name' => $file->getClientName(),
            'status'        => 'pending'
        ]);
        return redirect()->back()->with('success', 'Zdjęcie przesłane do moderacji.');
    }

    return redirect()->back()->with('error', 'Nie udało się zapisać pliku.');
}

    public function moderate() {
        return view('photos/moderate', ['photos' => (new PhotoModel())->findAll()]);
    }

    public function approve($id) { (new PhotoModel())->update($id, ['status' => 'approved']); return redirect()->back(); }
    public function reject($id) { (new PhotoModel())->update($id, ['status' => 'rejected']); return redirect()->back(); }
}