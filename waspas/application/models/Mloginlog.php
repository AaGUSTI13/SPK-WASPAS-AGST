<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mloginlog extends CI_Model {

    // Nama tabel di database
    private $table = 'login_log';

    /**
     * Menyimpan data log login ke database.
     * @param array $data Data yang akan disimpan (user_id, username, ip_address)
     * @return bool
     */
    public function save_login_log($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Mengambil semua data log login dari database.
     * @return array
     */
    public function get_all_login_logs()
    {
        $this->db->order_by('login_time', 'DESC');
        return $this->db->get($this->table)->result();
    }
}
