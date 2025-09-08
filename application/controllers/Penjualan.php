<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Penjualan_model');
        $this->load->helper(['url', 'form']);
    }

    // index diarahkan ke create
    
    public function index() {
        $data['penjualan'] = $this->Penjualan_model->get_all();
        $layout['data']  = $data;
        $layout['view']  = "penjualan/index";
        $this->load->view('components/layout', $layout);
    }

    // form create
    public function create() {
        if ($this->input->post()) {
            $produk_id = $this->input->post('produk_id', TRUE);
            $qty       = (float) $this->input->post('qty', TRUE);
            $harga     = (float) $this->input->post('harga', TRUE);
            $p         = (float) $this->input->post('p', TRUE);
            $l         = (float) $this->input->post('l', TRUE);

            // Hitung ulang untuk validasi
            $total_unit = $qty * $harga;
            $area       = $p * $l * $harga;

            $data = [
                'produk_id'   => $produk_id,
                'qty'         => $qty,
                'harga'       => $harga,
                'total_unit'  => $total_unit,
                'p'           => $p,
                'l'           => $l,
                'area'        => $area
            ];

            $this->Penjualan_model->insert($data);
            redirect('penjualan');
        } else {
            $this->load->view('penjualan/create');
        }
    }
}
