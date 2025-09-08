<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan_model extends CI_Model {
      
    public function get_all() {
        $this->db->select('penjualan.*, produk.nama as nama_produk, produk.kategori as kategori_produk');
        $this->db->from('penjualan');
        $this->db->join('produk', 'produk.id = penjualan.produk_id', 'left');
        return $this->db->get()->result();
    }

    public function insert($data) {
        return $this->db->insert('penjualan', $data);
    }
}
