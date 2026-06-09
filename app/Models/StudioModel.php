<?php

namespace App\Models;

use CodeIgniter\Model;

class StudioModel extends Model
{
    protected $table      = 'studios';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama',
        'alamat',
        'latitude',
        'longitude',
        'harga',
        'jam_buka',
        'rating',
        'gambar'
    ];

    // Ambil semua studio dengan koordinat dari kolom geom
    public function getAllStudios()
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT id, nama, alamat, harga, jam_buka, rating, gambar,
                   ST_Y(geom) AS latitude,
                   ST_X(geom) AS longitude
            FROM studios
            WHERE geom IS NOT NULL
        ");
        return $query->getResultArray();
    }

    // Cari studio terdekat dari titik (lat, lng) dalam radius meter
    public function getNearby(float $lat, float $lng, int $radius = 5000)
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT id, nama, alamat, harga, jam_buka, rating, gambar,
                   ST_Y(geom) AS latitude,
                   ST_X(geom) AS longitude,
                   ROUND(ST_Distance(
                       geom::geography,
                       ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography
                   )::numeric, 0) AS jarak_meter
            FROM studios
            WHERE ST_DWithin(
                geom::geography,
                ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography,
                ?
            )
            ORDER BY jarak_meter ASC
        ", [$lng, $lat, $lng, $lat, $radius]);
        return $query->getResultArray();
    }

    // Hitung jarak antara dua studio
    public function getJarak(int $id1, int $id2)
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT 
                a.nama AS studio_a,
                b.nama AS studio_b,
                ROUND(ST_Distance(
                    a.geom::geography,
                    b.geom::geography
                )::numeric, 0) AS jarak_meter
            FROM studios a, studios b
            WHERE a.id = ? AND b.id = ?
        ", [$id1, $id2]);
        return $query->getRowArray();
    }

    // Insert studio dengan PostGIS
    public function insertStudio(array $data)
    {
        $db = \Config\Database::connect();
        $db->query("
            INSERT INTO studios 
                (nama, alamat, latitude, longitude, harga, jam_buka, rating, gambar, geom)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?,
                ST_SetSRID(ST_MakePoint(?, ?), 4326)
            )
        ", [
            $data['nama'],
            $data['alamat'],
            $data['latitude'],
            $data['longitude'],
            $data['harga'],
            $data['jam_buka'],
            $data['rating'],
            $data['gambar'],
            $data['longitude'], // MakePoint(lng, lat)
            $data['latitude'],
        ]);
        return $db->insertID('studios_id_seq');
    }

    // Update studio dengan PostGIS
    public function updateStudio(int $id, array $data)
    {
        $db = \Config\Database::connect();
        $db->query("
            UPDATE studios SET
                nama      = ?,
                alamat    = ?,
                latitude  = ?,
                longitude = ?,
                harga     = ?,
                jam_buka  = ?,
                rating    = ?,
                gambar    = ?,
                geom      = ST_SetSRID(ST_MakePoint(?, ?), 4326)
            WHERE id = ?
        ", [
            $data['nama'],
            $data['alamat'],
            $data['latitude'],
            $data['longitude'],
            $data['harga'],
            $data['jam_buka'],
            $data['rating'],
            $data['gambar'],
            $data['longitude'],
            $data['latitude'],
            $id
        ]);
    }
}
