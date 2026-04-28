<?php

namespace App\Controllers;

use App\Models\ThreatModel;
use App\Models\ThreatControlMatrixModel;

class ThreatController extends BaseController
{
    protected $threatModel;
    protected $threatControlMatrixModel;

    public function __construct()
    {
        $this->threatModel = new ThreatModel();
        $this->threatControlMatrixModel = new ThreatControlMatrixModel();
    }

    public function index()
{
    $threatModel = new \App\Models\ThreatModel();
    $vulnerabilityModel = new \App\Models\VulnerabilityModel();

    $db = \Config\Database::connect();

    $data['threats'] = $db->table('threats')
        ->select('threats.*, GROUP_CONCAT(vulnerabilities.name SEPARATOR ", ") as vulnerability_names')
        ->join('threat_vulnerability', 'threat_vulnerability.threat_id = threats.id', 'left')
        ->join('vulnerabilities', 'vulnerabilities.id = threat_vulnerability.vulnerability_id', 'left')
        ->groupBy('threats.id')
        ->get()
        ->getResultArray();


    $data['vulnerabilities'] = $vulnerabilityModel->findAll();

    return view('threats/index', $data);
}

    // method untuk menyimpan ancaman baru
    public function store()
{
    $rules = [
        'name' => 'required|min_length[1]|max_length[255]',
        'description' => 'permit_empty',
        'category' => 'required|in_list[technical,process,people]',
        'frequency' => 'required|in_list[low,medium,high]',
        'likelihood' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
        'impact' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
        'vulnerability_ids' => 'required' // 🔥 wajib pilih minimal 1
    ];

    $messages = [
        'likelihood' => [
            'required' => 'Likelihood wajib diisi',
        ],
        'impact' => [
            'required' => 'Impact wajib diisi',
        ],
        'vulnerability_ids' => [
            'required' => 'Pilih minimal satu vulnerability'
        ]
    ];

    if (! $this->validate($rules, $messages)) {
        return redirect()->back()
            ->withInput()
            ->with('error', implode(' ', $this->validator->getErrors()));
    }

    // 🔥 ambil input
    $likelihood = (int) $this->request->getPost('likelihood');
    $impact     = (int) $this->request->getPost('impact');
    $vulnerability_ids = $this->request->getPost('vulnerability_ids');

    // 🔥 hitung score
    $risk_score = $likelihood * $impact;

    // 🔥 tentukan level
    if ($risk_score <= 5) {
        $risk_level = 'Low';
    } elseif ($risk_score <= 10) {
        $risk_level = 'Medium';
    } elseif ($risk_score <= 15) {
        $risk_level = 'High';
    } else {
        $risk_level = 'Critical';
    }

    // 🔥 data utama (TIDAK simpan vulnerability_ids di sini)
    $data = [
        'name' => $this->request->getPost('name'),
        'description' => $this->request->getPost('description'),
        'category' => $this->request->getPost('category'),
        'frequency' => $this->request->getPost('frequency'),
        'likelihood' => $likelihood,
        'impact' => $impact,
        'risk_score' => $risk_score,
        'risk_level' => $risk_level,
        'created_by' => session()->get('user_id'),
    ];

    // 🔥 simpan threat
    $this->threatModel->save($data);

    // 🔥 ambil ID threat yang baru
    $threat_id = $this->threatModel->insertID();

    // 🔥 koneksi DB
    $db = \Config\Database::connect();

    // 🔥 simpan ke tabel relasi
    if (!empty($vulnerability_ids)) {
        foreach ($vulnerability_ids as $vid) {
            $db->table('threat_vulnerability')->insert([
                'threat_id' => $threat_id,
                'vulnerability_id' => $vid
            ]);
        }
    }

    return redirect()->to('/threats')->with('success', 'Ancaman berhasil ditambahkan.');
}

    // method update ancaman
    public function update($id)
    {
        // pastikan ancaman dengan ID tersebut ada
        $threat = $this->threatModel->find($id);
        if (!$threat) {
            return redirect()->back()->with('error', 'Ancaman tidak ditemukan.');
        }

        $rules = [
            'name' => 'required|min_length[1]|max_length[255]',
            'description' => 'required',
            'category' => 'required|in_list[technical,process,people]',
            'frequency' => 'required|in_list[low,medium,high]',
        ];

        $messages = [
            'name' => [
                'required' => 'Nama ancaman wajib diisi.',
                'min_length' => 'Nama ancaman minimal 1 karakter.',
                'max_length' => 'Nama ancaman maksimal 255 karakter.',
            ],
            'description' => [
                'required' => 'Deskripsi ancaman wajib diisi.',
                'min_length' => 'Deskripsi ancaman minimal 1 karakter.',
            ],
            'category' => [
                'required' => 'Kategori ancaman wajib dipilih.',
                'in_list' => 'Kategori ancaman tidak valid.',
            ],
            'frequency' => [
                'required' => 'Frekuensi ancaman wajib dipilih.',
                'in_list' => 'Frekuensi ancaman tidak valid.',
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
            'frequency' => $this->request->getPost('frequency'),
        ];

        $saved = $this->threatModel->save($data);
        if (!$saved) {
            return redirect()->back()->with('error', 'Gagal memperbarui ancaman.');
        }

        return redirect()->to('/threats')->with('success', 'Ancaman berhasil diperbarui.');
    }

    // method untuk menghapus ancaman
    public function delete($id)
    {
        // pastikan ancaman dengan ID tersebut ada
        $threat = $this->threatModel->find($id);
        if (!$threat) {
            return redirect()->back()->with('error', 'Ancaman tidak ditemukan.');
        }

        $deleted = $this->threatModel->delete($id);
        if (!$deleted) {
            return redirect()->back()->with('error', 'Gagal menghapus ancaman.');
        }

        return redirect()->to('/threats')->with('success', 'Ancaman "' . esc($threat['name']) . '" berhasil dihapus.');
    }

    // method getData untuk API
    public function getData()
    {
        $threats = $this->threatModel->findAll();
        return $this->response->setJSON($threats);
    }

}
