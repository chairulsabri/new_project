<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BarangModel extends CI_Model
{

    public function get_all()
    {
        return $this->db->get('barang')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('barang', ['id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('barang', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('barang', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('barang');
    }

    public function get_totals_per_category()
    {
        $this->db->select('kategori, SUM(harga) as total');
        $this->db->group_by('kategori');
        return $this->db->get('barang')->result();
    }
}
