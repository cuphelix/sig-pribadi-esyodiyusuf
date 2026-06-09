<?php

namespace App\Controllers;

use App\Models\StudioModel;

class Admin extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new StudioModel();
    }

    public function dashboard()
    {
        $data['total'] = $this->model->countAll();
        $data['studios'] = $this->model->findAll();
        return view('admin/dashboard', $data);
    }

    public function studios()
    {
        $data['studios'] = $this->model->findAll();
        return view('admin/studios/index', $data);
    }

    public function create()
    {
        return view('admin/studios/create');
    }

    public function store()
    {
        $img = $this->request->getFile('gambar');
        $imgName = '';
        if ($img && $img->isValid()) {
            $imgName = $img->getRandomName();
            $img->move(FCPATH . 'uploads/studios', $imgName);
        }

        $this->model->insertStudio([
            'nama'      => $this->request->getPost('nama'),
            'alamat'    => $this->request->getPost('alamat'),
            'latitude'  => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude'),
            'harga'     => $this->request->getPost('harga'),
            'jam_buka'  => $this->request->getPost('jam_buka'),
            'rating'    => $this->request->getPost('rating'),
            'gambar'    => $imgName,
        ]);

        return redirect()->to('/admin/studios')->with('success', 'Studio berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['studio'] = $this->model->find($id);
        return view('admin/studios/edit', $data);
    }

    public function update($id)
    {
        $studio  = $this->model->find($id);
        $imgName = $studio['gambar'];

        $img = $this->request->getFile('gambar');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            if ($imgName && file_exists(FCPATH . 'uploads/studios/' . $imgName)) {
                unlink(FCPATH . 'uploads/studios/' . $imgName);
            }
            $imgName = $img->getRandomName();
            $img->move(FCPATH . 'uploads/studios', $imgName);
        }

        $this->model->updateStudio($id, [
            'nama'      => $this->request->getPost('nama'),
            'alamat'    => $this->request->getPost('alamat'),
            'latitude'  => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude'),
            'harga'     => $this->request->getPost('harga'),
            'jam_buka'  => $this->request->getPost('jam_buka'),
            'rating'    => $this->request->getPost('rating'),
            'gambar'    => $imgName,
        ]);

        return redirect()->to('/admin/studios')->with('success', 'Studio berhasil diupdate');
    }

    public function delete($id)
    {
        $studio = $this->model->find($id);
        if ($studio['gambar'] && file_exists(FCPATH . 'uploads/studios/' . $studio['gambar'])) {
            unlink(FCPATH . 'uploads/studios/' . $studio['gambar']);
        }
        $this->model->delete($id);
        return redirect()->to('/admin/studios')->with('success', 'Studio berhasil dihapus');
    }
}
