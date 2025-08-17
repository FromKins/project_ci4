<?php

namespace App\Models;

use CodeIgniter\Model;

class Barang_model extends Model
{
    protected $table = 'barang';

    public function getBarang($id = false)
    {
        if ($id === false) {
            return $this->findAll();
        } else {
            return $this->getWhere(['id_barang' => $id]);
        }
    }
    public function saveBarang($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
    public function updateBarang($id, $data)
{
    $builder = $this->db->table($this->table);
    $builder->where('id_barang', $id);
    if ($builder->update($data)) {
        echo '<script>
                alert("Sukses Update Data Barang");
                window.location="' . base_url('barang') . '"
            </script>';
    } else {
        echo '<script>
                alert("Gagal Update Data Barang");
                window.location="' . base_url('barang') . '"
            </script>';
    }
}

}
