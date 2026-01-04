<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wisata extends CI_Controller {

  public function __construct(){
    parent::__construct();
    $this->load->database();
    $this->load->library('session');
    $this->load->helper(['url','form']);
  }

  // ===== HALAMAN UTAMA + PENCARIAN =====
  public function index(){
    if(!$this->session->userdata('login')){
      redirect('auth/login');
    }

    $q = $this->input->get('q');

    if($q){
      $this->db->like('nama', $q);
      $this->db->or_like('lokasi', $q);
      $this->db->or_like('kategori', $q);
    }

    $data['destinasi'] = $this->db->get('destinasi')->result();
    $this->load->view('wisata/index',$data);
  }

  // ===== PEMESANAN =====
  public function pesan($id){
    if(!$this->session->userdata('login')){
      redirect('auth/login');
    }

    $d = $this->db->get_where('destinasi',['id'=>$id])->row();
    if(!$d) show_404();

    if($this->input->post()){
      $harga = ($this->input->post('tipe')=='Domestik')
                ? $d->harga_domestik
                : $d->harga_mancanegara;

      $total = $harga * $this->input->post('jumlah');

      $this->db->insert('pemesanan',[
        'id_wisata'=>$id,
        'nama'=>$this->input->post('nama'),
        'no_hp'=>$this->input->post('no_hp'),
        'jumlah'=>$this->input->post('jumlah'),
        'tipe'=>$this->input->post('tipe'),
        'total_harga'=>$total,
        'metode_pembayaran'=>$this->input->post('metode')
      ]);

      redirect('status?pesan=sukses');
    }

    $this->load->view('wisata/pesan',['d'=>$d]);
  }
}
