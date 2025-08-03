<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mdatakriteria extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->load->database(); // Pastikan database dimuat untuk operasi DB
    }

    /**
     * Mengambil semua data kriteria utama dari tabel tb_kriteria.
     * @return array Array asosiatif berisi semua data kriteria.
     */
    function get_data_kriteria()
    {
        $this->db->select('*');
        $this->db->from('tb_kriteria');
        $this->db->order_by('id_kriteria', 'asc');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Mengambil satu data kriteria utama berdasarkan ID dari tabel tb_kriteria.
     * Digunakan untuk mendapatkan detail kriteria terkait pilihan.
     * @param int $id_kriteria ID kriteria yang ingin diambil.
     * @return array|null Array asosiatif data kriteria, atau null jika tidak ditemukan.
     */
    public function get_data_kriteria_by_id($id_kriteria)
    {
        return $this->db->get_where('tb_kriteria', array('id_kriteria' => $id_kriteria))->row_array();
    }

    /**
     * Memperbarui data kriteria utama di tabel tb_kriteria.
     * CATATAN: Metode ini masih ada di model, tetapi tidak dipanggil dari UI Anda saat ini.
     * Ini bisa dihapus jika tidak ada fungsionalitas lain yang menggunakannya.
     * @param int $id_kriteria ID kriteria yang akan diperbarui.
     * @param array $params Data yang akan diperbarui (kd_kriteria, nama_kriteria).
     * @return bool True jika berhasil diperbarui, false jika gagal.
     */
    public function update_kriteria($id_kriteria, $params)
    {
        $this->db->where('id_kriteria', $id_kriteria);
        $this->db->update('tb_kriteria', $params);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Mengambil data nilai opsi untuk kriteria tertentu dari tabel tb_nilai_kriteria.
     * @param int $id_kriteria ID kriteria yang ingin diambil nilai opsinya.
     * @return array Array asosiatif berisi data nilai opsi untuk kriteria tersebut.
     */
    function get_data_nilai_kriteria($id_kriteria)
    {
        $this->db->select('*');
        $this->db->from('tb_nilai_kriteria');
        $this->db->where('id_kriteria', $id_kriteria); // Filter berdasarkan ID Kriteria
        $this->db->order_by('nilai', 'asc'); // Urutkan berdasarkan nilai agar rapi
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Mengambil satu data nilai kriteria berdasarkan id_nilai_kriteria dari tabel tb_nilai_kriteria.
     * Digunakan untuk edit pilihan nilai kriteria.
     * @param int $id_nilai_kriteria ID nilai kriteria yang ingin diambil.
     * @return array|null Array asosiatif data nilai kriteria, atau null jika tidak ditemukan.
     */
    function get_data_nilai_kriteria_id($id_nilai_kriteria)
    {
        return $this->db->get_where('tb_nilai_kriteria', array('id_nilai_kriteria' => $id_nilai_kriteria))->row_array();
    }

    /**
     * Menambahkan pilihan nilai kriteria baru ke tabel tb_nilai_kriteria.
     * @param array $params Data pilihan nilai (id_kriteria, pilihan, nilai).
     * @return int ID dari baris yang baru di-insert.
     */
    public function add_nilai_kriteria($params)
    {
        $this->db->insert('tb_nilai_kriteria', $params);
        return $this->db->insert_id();
    }

    /**
     * Memperbarui pilihan nilai kriteria di tabel tb_nilai_kriteria.
     * @param int $id_nilai_kriteria ID pilihan nilai kriteria yang akan diperbarui.
     * @param array $params Data yang akan diperbarui (pilihan, nilai).
     * @return bool True jika berhasil diperbarui, false jika gagal.
     */
    public function update_nilai_kriteria($id_nilai_kriteria, $params)
    {
        $this->db->where('id_nilai_kriteria', $id_nilai_kriteria);
        $this->db->update('tb_nilai_kriteria', $params);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Menghapus pilihan nilai kriteria dari tabel tb_nilai_kriteria.
     * @param int $id_nilai_kriteria ID pilihan nilai kriteria yang akan dihapus.
     * @return bool True jika berhasil dihapus, false jika gagal.
     */
    public function delete_nilai_kriteria($id_nilai_kriteria)
    {
        $this->db->where('id_nilai_kriteria', $id_nilai_kriteria);
        $this->db->delete('tb_nilai_kriteria');
        return $this->db->affected_rows() > 0;
    }

    /**
     * Menghitung total jumlah kriteria yang ada di database dari tabel tb_kriteria.
     * @return int Jumlah total kriteria.
     */
    public function count_all_kriteria()
    {
        return $this->db->count_all('tb_kriteria');
    }
}