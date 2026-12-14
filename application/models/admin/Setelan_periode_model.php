<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setelan_periode_model extends CI_Model
{
    private $table = 'periode_pendaftaran';
    public function get_all()
    {
        return $this->db->order_by('tahun_ajaran', 'DESC')->order_by('gelombang', 'DESC')->order_by('id', 'DESC')->get($this->table)->result();
    }
    public function get_by_id($id)
    {
        return $this->db->where('id', (int) $id)->get($this->table)->row();
    }
    public function combination_exists($year, $wave, $except_id = 0)
    {
        $this->db->from($this->table)->where('tahun_ajaran', $year)->where('gelombang', (int) $wave);
        if ((int) $except_id > 0) $this->db->where('id !=', (int) $except_id);
        return $this->db->count_all_results() > 0;
    }
    public function insert(array $data) { return $this->db->insert($this->table, $data); }
    public function update($id, array $data) { return $this->db->where('id', (int) $id)->update($this->table, $data); }
    
    public function delete($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            return [
                'status'  => false,
                'message' => 'ID periode tidak valid.'
            ];
        }

        // Periksa apakah periode digunakan pada jadwal seleksi.
        $jadwal = $this->db
            ->where('periode_id', $id)
            ->count_all_results('jadwal_seleksi');

        if ($jadwal > 0) {
            return [
                'status'  => false,
                'message' => 'Periode tidak dapat dihapus karena sudah digunakan pada jadwal seleksi.'
            ];
        }

        // Periksa apakah periode digunakan pada pendaftaran.
        $pendaftaran = $this->db
            ->where('periode_id', $id)
            ->count_all_results('pendaftaran');

        if ($pendaftaran > 0) {
            return [
                'status'  => false,
                'message' => 'Periode tidak dapat dihapus karena sudah memiliki data pendaftaran.'
            ];
        }

        $deleted = $this->db
            ->where('id', $id)
            ->delete($this->table);

        if (!$deleted || $this->db->affected_rows() <= 0) {
            return [
                'status'  => false,
                'message' => 'Periode gagal dihapus. Silakan coba kembali.'
            ];
        }

        return [
            'status'  => true,
            'message' => 'Periode berhasil dihapus.'
        ];
    }

    public function get_periode_tampil()
    {
        return $this->db
            ->where('tampilkan', 1)
            ->limit(1)
            ->get($this->table)
            ->row();
    }

    public function set_tampilkan($id, $tampilkan)
    {
        $id = (int) $id;
        $tampilkan = (int) $tampilkan;

        $this->db->trans_begin();

        // Kunci baris periode untuk mencegah dua aktivasi bersamaan.
        $this->db->query(
            'SELECT id FROM periode_pendaftaran ORDER BY id FOR UPDATE'
        );

        $periode = $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row();

        if (!$periode) {
            $this->db->trans_rollback();
            return false;
        }

        if ($tampilkan === 1) {
            // Nonaktifkan seluruh periode terlebih dahulu.
            $this->db->update($this->table, [
                'tampilkan' => 0
            ]);
        }

        // Aktifkan/nonaktifkan periode yang dipilih.
        $this->db
            ->where('id', $id)
            ->update($this->table, [
                'tampilkan' => $tampilkan
            ]);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    /**
     * Mengambil periode pendaftaran yang sedang dibuka.
     * Mempertimbangkan status dan rentang tanggal pendaftaran.
     */
    public function get_status_pendaftaran()
    {
        $today = date('Y-m-d');

        $periode = $this->get_periode_tampil();

        if (!$periode) {
            return [
                'terbuka' => false,
                'status' => 'belum_dibuka',
                'pesan' => 'Pendaftaran Belum Dibuka',
                'deskripsi' => 'Saat ini belum ada periode pendaftaran yang diumumkan oleh panitia.',
                'periode' => null
            ];
        }

        if ($periode->status === 'belum_dibuka') {
            return [
                'terbuka' => false,
                'status' => 'belum_dibuka',
                'pesan' => 'Pendaftaran Belum Dibuka',
                'deskripsi' => 'Pendaftaran Gelombang ' . $periode->gelombang . ' belum dibuka oleh panitia.',
                'periode' => $periode
            ];
        }

        if ($periode->status === 'ditutup') {
            return [
                'terbuka' => false,
                'status' => 'ditutup',
                'pesan' => 'Pendaftaran Gelombang ' . $periode->gelombang . ' Telah Ditutup',
                'deskripsi' => 'Pendaftaran gelombang ini telah ditutup. Silakan menunggu informasi berikutnya.',
                'periode' => $periode
            ];
        }

        if ($today < $periode->tanggal_mulai) {
            return [
                'terbuka' => false,
                'status' => 'belum_dimulai',
                'pesan' => 'Pendaftaran Belum Dimulai',
                'deskripsi' => 'Pendaftaran Gelombang ' . $periode->gelombang .
                    ' akan dimulai pada ' . date('d-m-Y', strtotime($periode->tanggal_mulai)) . '.',
                'periode' => $periode
            ];
        }

        if ($today > $periode->tanggal_selesai) {
            return [
                'terbuka' => false,
                'status' => 'ditutup',
                'pesan' => 'Pendaftaran Gelombang ' . $periode->gelombang . ' Telah Ditutup',
                'deskripsi' => 'Masa pendaftaran gelombang ini telah berakhir.',
                'periode' => $periode
            ];
        }

        return [
            'terbuka' => true,
            'status' => 'dibuka',
            'pesan' => 'Pendaftaran Sedang Dibuka',
            'deskripsi' => 'Silakan lengkapi formulir untuk membuat akun pendaftaran.',
            'periode' => $periode
        ];
    }
}
