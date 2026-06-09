<?php

namespace App\Controllers;

use App\Models\StudioModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new StudioModel();
        $data['studios'] = $model->getAllStudios();
        return view('home/index', $data);
    }

    public function about()
    {
        return view('home/about');
    }

    public function map()
    {
        return view('home/map');
    }

    // API untuk semua studio (dipakai Leaflet)
    public function apiStudios()
    {
        $model = new StudioModel();
        return $this->response->setJSON($model->getAllStudios());
    }

    // API studio terdekat — dipanggil dari peta
    public function apiNearby()
    {
        $lat    = (float) $this->request->getGet('lat');
        $lng    = (float) $this->request->getGet('lng');
        $radius = (int)   ($this->request->getGet('radius') ?? 5000);

        if (!$lat || !$lng) {
            return $this->response->setJSON(['error' => 'lat dan lng wajib diisi']);
        }

        $model = new StudioModel();
        $data  = $model->getNearby($lat, $lng, $radius);
        return $this->response->setJSON($data);
    }

    // API jarak dua studio
    public function apiJarak()
    {
        $id1 = (int) $this->request->getGet('id1');
        $id2 = (int) $this->request->getGet('id2');

        $model = new StudioModel();
        $data  = $model->getJarak($id1, $id2);
        return $this->response->setJSON($data);
    }
}
