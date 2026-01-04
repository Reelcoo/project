<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

  public function __construct(){
    parent::__construct();
    $this->load->database();
    $this->load->library('session');
    $this->load->helper(['url','form']);

    if($this->session->userdata('role') != 'admin'){
      redirect('auth/login');
    }
  }

  // ================= VERIFIKASI =================
  public function verifikasi(){
    $data['pesanan'] = $this->db->get('pemesanan')->result();
    $this->load->view('admin/verifikasi', $data);
  }

  // ================= TAMBAH WISATA =================
  public function tambah(){
    if($this->input->post()){
      $img = time().'_'.$_FILES['gambar']['name'];
      move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        FCPATH.'public/img/'.$img
      );

      $this->db->insert('destinasi',[
        'nama' => $this->input->post('nama'),
        'lokasi' => $this->input->post('lokasi'),
        'kategori' => $this->input->post('kategori'),
        'deskripsi' => $this->input->post('deskripsi'),
        'gambar' => $img,
        'harga_domestik' => $this->input->post('hd'),
        'harga_mancanegara' => $this->input->post('hm'),
        'parkir_motor' => $this->input->post('pm'),
        'parkir_mobil' => $this->input->post('pb')
      ]);

      redirect('wisata');
    }

    $this->load->view('admin/tambah');
  }

  // ================= EDIT WISATA =================
  public function edit($id){
    $d = $this->db->get_where('destinasi',['id'=>$id])->row();
    if(!$d) show_404();

    if($this->input->post()){
      $img = $d->gambar;

      if(!empty($_FILES['gambar']['name'])){
        $img = time().'_'.$_FILES['gambar']['name'];
        move_uploaded_file(
          $_FILES['gambar']['tmp_name'],
          FCPATH.'public/img/'.$img
        );
      }

      $this->db->where('id',$id)->update('destinasi',[
        'nama'=>$this->input->post('nama'),
        'lokasi'=>$this->input->post('lokasi'),
        'kategori'=>$this->input->post('kategori'),
        'deskripsi'=>$this->input->post('deskripsi'),
        'gambar'=>$img,
        'harga_domestik'=>$this->input->post('hd'),
        'harga_mancanegara'=>$this->input->post('hm'),
        'parkir_motor'=>$this->input->post('pm'),
        'parkir_mobil'=>$this->input->post('pb')
      ]);

      redirect('wisata');
    }

    $this->load->view('admin/edit',['d'=>$d]);
  }

  // ================= HAPUS WISATA =================
  public function hapus($id){
    $d = $this->db->get_where('destinasi',['id'=>$id])->row();
    if($d){
      $file = FCPATH.'public/img/'.$d->gambar;
      if(file_exists($file)) unlink($file);
      $this->db->delete('destinasi',['id'=>$id]);
    }
    redirect('wisata');
  }

  // ================= SET STATUS =================
  public function set_status($id,$status){
    if(!in_array($status,['Lunas','Ditolak'])) show_404();

    $cek = $this->db->get_where('pembayaran',['id_pemesanan'=>$id])->row();

    if($cek){
      $this->db->where('id_pemesanan',$id)
               ->update('pembayaran',['status'=>$status]);
    } else {
      $this->db->insert('pembayaran',[
        'id_pemesanan'=>$id,
        'status'=>$status
      ]);
    }

    redirect('admin/verifikasi');
  }

} // ⬅️ JANGAN TAMBAH APA-APA SETELAH INI
