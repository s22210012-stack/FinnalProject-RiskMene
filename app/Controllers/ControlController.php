<?php

namespace App\Controllers;

use App\Models\ControlModel;

class ControlController extends BaseController
{
    protected $controlModel;
protected $threatModel;

public function __construct()
{
    $this->controlModel = new \App\Models\ControlsModel();
    $this->threatModel = new \App\Models\ThreatModel();
}

    public function index()
{
    // ambil data control
    $data['controls'] = $this->controlModel->findAll();

    // 🔥 TAMBAHKAN DI SINI
    $data['threats'] = $this->threatModel->findAll();

    return view('controls/index', $data);
}

    // method untuk menyimpan ancaman baru
    public function store()
    {
        $rules = [
            'name' => 'required|min_length[1]|max_length[255]',
            'description' => 'permit_empty', // ✅ tidak wajib lagi
            'category' => 'required|in_list[technical,process,people]',
            'cost' => 'required|numeric',
        ];

        $messages = [
            'name' => [
                'required' => 'Nama ancaman wajib diisi.',
                'min_length' => 'Nama ancaman minimal 3 karakter.',
                'max_length' => 'Nama ancaman maksimal 255 karakter.',
            ],
            'description' => [
                'required' => 'Deskripsi ancaman wajib diisi.',
                'min_length' => 'Deskripsi ancaman minimal 10 karakter.',
            ],
            'category' => [
                'required' => 'Kategori ancaman wajib dipilih.',
                'in_list' => 'Kategori ancaman tidak valid.',
            ],
            'cost' => [
                'required' => 'Biaya ancaman wajib diisi.',
                'numeric' => 'Biaya ancaman harus berupa angka.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'cost' => $this->request->getPost('cost'),
            'created_by' => session()->get('user_id'),
        ];

        $this->controlModel->save($data);

$control_id = $this->controlModel->insertID();

$threat_ids = $this->request->getPost('threat_ids');

$db = \Config\Database::connect();

if (!empty($threat_ids)) {
    foreach ($threat_ids as $tid) {
        $db->table('control_threat')->insert([
            'control_id' => $control_id,
            'threat_id'  => $tid
        ]);
    }
}

        return redirect()->to('/controls')->with('success', 'Kontrol berhasil ditambahkan.');
    }

    // method update kontrol
    public function update($id)
    {
        // pastikan kontrol dengan ID tersebut ada
        $control = $this->controlModel->find($id);
        if (!$control) {
            return redirect()->back()->with('error', 'Kontrol tidak ditemukan.');
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty',
            'category' => 'required|in_list[technical,process,people]',
            'cost' => 'required|numeric',
        ];

        $messages = [
            'name' => [
                'required' => 'Nama ancaman wajib diisi.',
                'min_length' => 'Nama ancaman minimal 1 karakter.',
                'max_length' => 'Nama ancaman maksimal 255 karakter.',
            ],
            'description' => [
                'required' => 'Deskripsi ancaman wajib diisi.',
              
            ],
            'category' => [
                'required' => 'Kategori ancaman wajib dipilih.',
                'in_list' => 'Kategori ancaman tidak valid.',
            ],
            'cost' => [
                'required' => 'Biaya ancaman wajib diisi.',
                'numeric' => 'Biaya ancaman harus berupa angka.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'id' => $id,
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'cost' => $this->request->getPost('cost'),
        ];

        $saved = $this->controlModel->save($data);
        if (!$saved) {
            return redirect()->back()->with('error', 'Gagal memperbarui kontrol.');
        }

        return redirect()->to('/controls')->with('success', 'Kontrol berhasil diperbarui.');
    }

    // method untuk menghapus ancaman
    public function delete($id)
    {
        // pastikan kontrol dengan ID tersebut ada
        $control = $this->controlModel->find($id);
        if (!$control) {
            return redirect()->back()->with('error', 'Kontrol tidak ditemukan.');
        }

        $deleted = $this->controlModel->delete($id);
        if (!$deleted) {
            return redirect()->back()->with('error', 'Gagal menghapus kontrol.');
        }

        return redirect()->to('/controls')->with('success', 'Kontrol "' . esc($control['name']) . '" berhasil dihapus.');
    }

    // method getData untuk API
    public function getData()
    {
        $threats = $this->controlModel->findAll();
        return $this->response->setJSON($threats);
    }

}
