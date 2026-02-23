<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('BarangModel');
    }

    public function index()
    {
        $data['title'] = 'Daftar Barang';
        $data['barang'] = $this->BarangModel->get_all();
        $this->load->view('layout/header', $data);
        $this->load->view('barang/index', $data);
        $this->load->view('layout/footer');
    }

    public function add()
    {
        $data['title'] = 'Tambah Barang';
        $this->load->view('layout/header', $data);
        $this->load->view('barang/add', $data);
        $this->load->view('layout/footer');
    }

    public function save()
    {
        $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('tanggal_pembelian', 'Tanggal Pembelian', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->add();
        } else {
            $data = [
                'nama_barang' => $this->input->post('nama_barang'),
                'kategori' => $this->input->post('kategori'),
                'harga' => $this->input->post('harga'),
                'tanggal_pembelian' => $this->input->post('tanggal_pembelian')
            ];
            $this->BarangModel->insert($data);
            $this->session->set_flashdata('success', 'Barang berhasil ditambahkan.');
            redirect('barang');
        }
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Barang';
        $data['barang'] = $this->BarangModel->get_by_id($id);
        if (!$data['barang']) {
            show_404();
        }
        $this->load->view('layout/header', $data);
        $this->load->view('barang/edit', $data);
        $this->load->view('layout/footer');
    }

    public function update()
    {
        $id = $this->input->post('id');
        $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('tanggal_pembelian', 'Tanggal Pembelian', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
        } else {
            $data = [
                'nama_barang' => $this->input->post('nama_barang'),
                'kategori' => $this->input->post('kategori'),
                'harga' => $this->input->post('harga'),
                'tanggal_pembelian' => $this->input->post('tanggal_pembelian')
            ];
            $this->BarangModel->update($id, $data);
            $this->session->set_flashdata('success', 'Barang berhasil diperbarui.');
            redirect('barang');
        }
    }

    public function delete($id)
    {
        $this->BarangModel->delete($id);
        $this->session->set_flashdata('success', 'Barang berhasil dihapus.');
        redirect('barang');
    }
}
