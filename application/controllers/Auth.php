<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

  public function __construct(){
    parent::__construct();
    // Load database & session (sesuai kebutuhan login)
    $this->load->database();
    $this->load->library('session');
    $this->load->helper(['url','form']);
  }

  /* =====================
     LOGIN
     ===================== */
  public function login(){
    // Jika sudah login, langsung ke halaman utama
    if($this->session->userdata('login')){
      redirect('wisata');
    }

    if($this->input->post()){
      $username = $this->input->post('username');
      $password = $this->input->post('password');

      // Query sama seperti file login.php kamu
      $q = $this->db->get_where('users',[
        'username' => $username,
        'password' => $password
      ]);

      if($q->num_rows() > 0){
        $u = $q->row();

        // Set session (pengganti $_SESSION)
        $this->session->set_userdata([
          'login' => true,
          'role'  => $u->role
        ]);

        redirect('wisata'); // pengganti index.php
      } else {
        $data['err'] = 'Login gagal';
      }
    }

    // Load view login
    $this->load->view('auth/login', isset($data)?$data:NULL);
  }

  /* =====================
     REGISTER
     ===================== */
  public function register(){
    if($this->input->post()){
      // Sama persis dengan register.php kamu
      $this->db->insert('users',[
        'username' => $this->input->post('username'),
        'password' => $this->input->post('password'),
        'role'     => 'user'
      ]);

      redirect('auth/login');
    }

    // Load view register
    $this->load->view('auth/register');
  }

  /* =====================
     LOGOUT
     ===================== */
  public function logout(){
    // Hapus session (pengganti session_destroy)
    $this->session->sess_destroy();
    redirect('auth/login');
  }
}
