<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    private $table = 'laporan';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Ambil semua laporan (Fitur Read)
     */
    public function get_all()
    {
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Ambil satu laporan berdasarkan ID
     */
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row();
    }

    /**
     * Insert laporan baru (Fitur Create)
     */
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update laporan (Fitur Update)
     */
    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Hapus laporan (Fitur Delete)
     */
    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Hitung total semua laporan
     */
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    /**
     * Hitung laporan berdasarkan status
     */
    public function count_by_status($status)
    {
        $this->db->where('status', $status);
        return $this->db->count_all_results($this->table);
    }
}
