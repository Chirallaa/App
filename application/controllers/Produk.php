<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->helper(['url', 'form']);
    }

    public function index() {
        $data['produk'] = $this->Produk_model->get_all();
        $layout['data']  = $data;
        $layout['view']  = "produk/index";
        $this->load->view('components/layout', $layout);
    }

    public function create() {
        if ($this->input->post()) {
            $data = [
                'nama' => $this->input->post('nama', TRUE),
                'kategori' => $this->input->post('kategori', TRUE),
                'deskripsi' => $this->input->post('deskripsi', TRUE)
            ];
            $this->Produk_model->insert($data);
            redirect('produk');
        }
        
        $this->load->view('produk/create');
    }

   public function edit($id = null) {
    if ($id === null) {
        show_404(); // atau redirect('produk');
    }

    if ($this->input->post()) {
        $data = [
            'nama' => $this->input->post('nama', TRUE),
            'kategori' => $this->input->post('kategori', TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE)
        ];
        $this->Produk_model->update($id, $data);
        redirect('produk');
    }

    $data['produk'] = $this->Produk_model->get_by_id($id);
    $this->load->view('produk/edit', $data);
}


    public function delete($id) {
        $this->Produk_model->delete($id);
        redirect('produk');
    }
}
