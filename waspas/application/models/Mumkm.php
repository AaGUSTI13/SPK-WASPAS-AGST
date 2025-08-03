<?php if (!defined('BASEPATH')) exit('No Direct Script Access Allowed');

class Mumkm extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }

    /**
     * Menghitung jumlah user berdasarkan level.
     * Digunakan untuk menghitung jumlah user UMKM atau Admin.
     * @param int $level Level user yang ingin dihitung.
     * @return int Jumlah user dengan level tersebut.
     */
    function get_data_user_count($level)
    {
        $this->db->select('count(*) as allcount');
        $this->db->from('tb_user');
        $this->db->where('level', $level);
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]['allcount'];
    }

    /**
     * Menghitung total jumlah alternatif (UMKM) yang ada di database.
     * Metode ini sebelumnya bernama get_data_count(), diubah namanya agar lebih jelas.
     * @return int Jumlah total alternatif (UMKM).
     */
    function count_all_umkm()
    {
        return $this->db->count_all('tb_alternatif'); // Menghitung semua baris di tabel tb_alternatif
    }

    /**
     * Mengambil semua data UMKM dari tabel tb_alternatif.
     * @return array Array asosiatif berisi semua data UMKM.
     */
    function get_data_umkm()
    {
        $this->db->select('*');
        $this->db->from('tb_alternatif');
        $this->db->order_by('id_umkm', 'asc');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Mengambil semua data nilai UMKM dengan join ke data UMKM dasar.
     * @return array Array asosiatif berisi data nilai UMKM dan info dasar UMKM.
     */
    function get_data_umkm_nilai()
    {
        // Asumsi: tb_umkm adalah tabel yang menyimpan nilai kriteria UMKM
        // dan tb_alternatif adalah tabel data dasar UMKM.
        $this->db->select('TBN.id_umkm_nilai, TBN.id_umkm, TBN.C1, TBN.C2, TBN.C3, TBN.C4, TBN.C5, TBN.C6, TBN.C7, TA.nama AS nm_pdk');
        $this->db->from('tb_umkm AS TBN'); // TBN = Tabel Nilai
        $this->db->join('tb_alternatif AS TA', 'TA.id_umkm = TBN.id_umkm', 'left'); // TA = Tabel Alternatif
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Mengambil data nilai kriteria UMKM berdasarkan ID UMKM.
     * Mengembalikan array hasil query.
     * @param int $id ID UMKM.
     * @return array Array asosiatif berisi data nilai kriteria UMKM.
     */
    function get_data_umkm_nilaic_id($id)
    {
        $this->db->select('*');
        $this->db->from('tb_umkm'); // Asumsi tb_umkm adalah tabel nilai kriteria
        $this->db->where('id_umkm', $id);
        $this->db->order_by('id_umkm_nilai', 'asc');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Mengambil satu baris data nilai UMKM dan data dasar UMKM berdasarkan ID UMKM.
     * Digunakan untuk menampilkan detail UMKM di dashboard UMKM.
     * @param int $id ID UMKM.
     * @return array|null Array asosiatif data UMKM dan nilainya, atau null jika tidak ditemukan.
     */
    function get_data_umkm_nilai_get($id)
    {
        // Asumsi: tb_umkm adalah tabel yang menyimpan nilai kriteria UMKM
        // dan tb_alternatif adalah tabel data dasar UMKM.
        $this->db->select('TA.*, TA.nama AS nm_pdk, TBN.*'); // TA = Tabel Alternatif, TBN = Tabel Nilai
        $this->db->from('tb_alternatif AS TA');
        $this->db->join('tb_umkm AS TBN', 'TBN.id_umkm = TA.id_umkm', 'left');
        $this->db->where('TA.id_umkm', $id);
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Mengambil satu data UMKM berdasarkan ID UMKM dari tabel tb_alternatif.
     * @param int $id ID UMKM.
     * @return array|null Array asosiatif data UMKM, atau null jika tidak ditemukan.
     */
    function get_data_umkm_id($id)
    {
        return $this->db->get_where('tb_alternatif', array('id_umkm' => $id))->row_array();
    }

    /**
     * Mengambil satu data UMKM berdasarkan NIK (Nomor Induk Kependudukan) dari tabel tb_alternatif.
     * Digunakan untuk mencari UMKM berdasarkan username (yang diasumsikan adalah NIK).
     * @param string $nik NIK UMKM.
     * @return array|null Array asosiatif data UMKM, atau null jika tidak ditemukan.
     */
    function get_data_umkm_username($nik)
    {
        return $this->db->get_where('tb_alternatif', array('nik' => $nik))->row_array();
    }

    /**
     * Mengambil satu data nilai UMKM berdasarkan id_umkm_nilai dari tabel tb_umkm.
     * @param int $id ID nilai UMKM.
     * @return array|null Array asosiatif data nilai UMKM, atau null jika tidak ditemukan.
     */
    function get_data_umkm_nilai_id($id)
    {
        return $this->db->get_where('tb_umkm', array('id_umkm_nilai' => $id))->row_array();
    }

    /**
     * Memperbarui password user di tabel tb_user.
     * @param int $id ID user.
     * @param array $params Data yang akan diperbarui.
     * @return int ID yang di-insert (ini mungkin salah, seharusnya affected_rows untuk update).
     */
    function edit_pass($id, $params)
    {
        $this->db->where('id', $id);
        $this->db->update('tb_user', $params);
        return $this->db->affected_rows(); // Lebih tepat mengembalikan affected_rows untuk update
    }

    /**
     * Menghapus data UMKM dari tabel tb_alternatif.
     * @param int $id ID UMKM yang akan dihapus.
     * @return bool True jika berhasil dihapus, false jika gagal.
     */
    function delete_umkm($id)
    {
        return $this->db->delete('tb_alternatif', array('id_umkm' => $id));
    }

    /**
     * Menghapus data login user dari tabel tb_user berdasarkan username.
     * @param string $id Username user yang akan dihapus.
     * @return bool True jika berhasil dihapus, false jika gagal.
     */
    function delete_umkm_login($id)
    {
        return $this->db->delete('tb_user', array('username' => $id));
    }

    /**
     * Menghapus data nilai UMKM dari tabel tb_umkm berdasarkan id_umkm.
     * @param int $id ID UMKM yang akan dihapus nilai kriteria-nya.
     * @return bool True jika berhasil dihapus, false jika gagal.
     */
    function delete_umkm_nilai2($id)
    {
        return $this->db->delete('tb_umkm', array('id_umkm' => $id));
    }

    /**
     * Menghapus data nilai UMKM dari tabel tb_umkm berdasarkan id_umkm_nilai.
     * @param int $id ID nilai UMKM yang akan dihapus.
     * @return bool True jika berhasil dihapus, false jika gagal.
     */
    function delete_umkm_nilai($id)
    {
        return $this->db->delete('tb_umkm', array('id_umkm_nilai' => $id));
    }

    /**
     * Menambahkan data UMKM baru ke tabel tb_alternatif.
     * @param array $params Data UMKM yang akan ditambahkan.
     * @return int ID dari baris yang baru di-insert.
     */
    function add_umkm($params)
    {
        $this->db->insert('tb_alternatif', $params);
        return $this->db->insert_id();
    }

    /**
     * Menambahkan data login user baru ke tabel tb_user.
     * @param array $params Data user yang akan ditambahkan.
     * @return int ID dari baris yang baru di-insert.
     */
    function add_umkm_login($params)
    {
        $this->db->insert('tb_user', $params);
        return $this->db->insert_id();
    }

    /**
     * Menghitung jumlah UMKM yang belum menginputkan data kriteria.
     * Asumsi: UMKM dianggap belum input data jika tidak ada entri di tabel tb_umkm
     * yang berelasi dengan id_umkm dari tb_alternatif.
     * @return int Jumlah UMKM yang belum input data kriteria.
     */
    public function count_umkm_belum_input_data()
    {
        $this->db->select('COUNT(DISTINCT TA.id_umkm) as total_belum_input');
        $this->db->from('tb_alternatif AS TA');
        $this->db->join('tb_umkm AS TBN', 'TA.id_umkm = TBN.id_umkm', 'left');
        $this->db->where('TBN.id_umkm_nilai IS NULL'); // Jika belum ada entri di tb_umkm (tabel nilai)
        $query = $this->db->get();
        return $query->row()->total_belum_input;
    }

    // --- METODE BARU UNTUK MENAMBAH DAN MEMPERBARUI NILAI KRITERIA ---

    /**
     * Menambahkan data nilai kriteria UMKM baru ke tabel tb_umkm.
     * @param array $params Data nilai kriteria (id_umkm, C1, C2, ..., C7).
     * @return int ID dari baris yang baru di-insert.
     */
    function add_umkm_nilai_kriteria($params)
    {
        $this->db->insert('tb_umkm', $params);
        return $this->db->insert_id();
    }

    /**
     * Memperbarui data dasar UMKM di tabel tb_alternatif.
     * @param int $id ID UMKM yang akan diperbarui.
     * @param array $params Data yang akan diperbarui.
     * @return bool True jika berhasil diperbarui, false jika gagal.
     */
    function update_umkm($id, $params)
    {
        $this->db->where('id_umkm', $id);
        $this->db->update('tb_alternatif', $params);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Memperbarui nilai-nilai kriteria untuk UMKM tertentu di tabel tb_umkm.
     * @param int $id_umkm_nilai ID dari baris di tabel tb_umkm yang akan diperbarui.
     * @param array $params Data kriteria (C1, C2, dst.) yang akan diperbarui.
     * @return bool True jika berhasil diperbarui, false jika gagal.
     */
    function update_umkm_nilai_kriteria($id_umkm_nilai, $params)
    {
        $this->db->where('id_umkm_nilai', $id_umkm_nilai);
        $this->db->update('tb_umkm', $params);
        return $this->db->affected_rows() > 0;
    }
}
