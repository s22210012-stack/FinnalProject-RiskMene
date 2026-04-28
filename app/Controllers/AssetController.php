<?php

namespace App\Controllers;

use App\Models\AssetModel;

class AssetController extends BaseController
{
    protected $assetModel;

    public function __construct()
    {
        $this->assetModel = new AssetModel();
    }

    // halaman asset
    public function index()
    {
        $assets = $this->assetModel->getAssetsWithCreator();

        return view('assets/index', [
            'title' => 'Assets',
            'assets' => $assets,
            'totalValue' => $this->assetModel->getTotalValue()
        ]);
    }

    public function store()
    {
        $rules = [
            'name'  => 'required|min_length[1]|max_length[255]',
            'type'  => 'required|in_list[tangible,intangible]',
            'value' => 'required|numeric|greater_than[0]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama aset wajib diisi.',
                'min_length' => 'Nama aset minimal 1 karakter.',
                'max_length' => 'Nama aset maksimal 255 karakter.',
            ],
            'type' => [
                'required' => 'Tipe aset wajib dipilih.',
                'in_list'  => 'Tipe aset tidak valid.',
            ],
            'value' => [
                'required'     => 'Nilai aset wajib diisi.',
                'numeric'      => 'Nilai aset harus berupa angka.',
                'greater_than' => 'Nilai aset harus lebih dari 0.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'name'        => $this->request->getPost('name'),
            'type'        => $this->request->getPost('type'),
            'value'       => $this->request->getPost('value'),
            'description' => $this->request->getPost('description') ?? null,
            'created_by'  => session()->get('user_id'),
        ];

        $saved = $this->assetModel->save($data);

        if (! $saved) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data aset. Silakan coba lagi.');
        }

        return redirect()->to(base_url('assets'))
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function update($id)
    {
        // Pastikan data ada
        $asset = $this->assetModel->find($id);

        if (! $asset) {
            return redirect()->to(base_url('assets'))
                ->with('error', 'Data aset tidak ditemukan.');
        }

        $rules = [
            'name'  => 'required|min_length[1]|max_length[255]',
            'type'  => 'required|in_list[tangible,intangible]',
            'value' => 'required|numeric|greater_than[0]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama aset wajib diisi.',
                'min_length' => 'Nama aset minimal 1 karakter.',
                'max_length' => 'Nama aset maksimal 255 karakter.',
            ],
            'type' => [
                'required' => 'Tipe aset wajib dipilih.',
                'in_list'  => 'Tipe aset tidak valid.',
            ],
            'value' => [
                'required'     => 'Nilai aset wajib diisi.',
                'numeric'      => 'Nilai aset harus berupa angka.',
                'greater_than' => 'Nilai aset harus lebih dari 0.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'id'          => $id,
            'name'        => $this->request->getPost('name'),
            'type'        => $this->request->getPost('type'),
            'value'       => $this->request->getPost('value'),
            'description' => $this->request->getPost('description') ?? null,
        ];

        $saved = $this->assetModel->save($data);

        if (! $saved) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data aset. Silakan coba lagi.');
        }

        return redirect()->to(base_url('assets'))
            ->with('success', 'Aset berhasil diperbarui.');
    }

    public function delete($id)
    {
        $asset = $this->assetModel->find($id);

        if (! $asset) {
            return redirect()->to(base_url('assets'))
                ->with('error', 'Data aset tidak ditemukan.');
        }

        $deleted = $this->assetModel->delete($id);

        if (! $deleted) {
            return redirect()->to(base_url('assets'))
                ->with('error', 'Gagal menghapus data aset. Silakan coba lagi.');
        }

        return redirect()->to(base_url('assets'))
            ->with('success', 'Aset "' . esc($asset['name']) . '" berhasil dihapus.');
    }

    public function getData()
    {
        $assets = $this->assetModel->findAll();
        return $this->response->setJSON($assets);
    }

}
