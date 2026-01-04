<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Status extends CI_Controller {

  public function __construct(){
    parent::__construct();
    $this->load->database();
    $this->load->library('session');
    $this->load->helper(['url','form']);
    $this->config->load('wisata');
  }

  public function index(){
    if(!$this->session->userdata('login')){
      redirect('auth/login');
    }

    if($this->input->post()){
      $q = $this->input->post('cari');
      $this->db->select('p.*, pb.status');
      $this->db->from('pemesanan p');
      $this->db->join('pembayaran pb','pb.id_pemesanan=p.id','left');
      $this->db->like('p.id',$q);
      $this->db->or_like('p.nama',$q);
      $this->db->or_like('p.no_hp',$q);
      $data['hasil'] = $this->db->get()->result();
    }

    $data['no_pembayaran'] = $this->config->item('no_pembayaran');
    $this->load->view('status',$data ?? NULL);
  }
}
