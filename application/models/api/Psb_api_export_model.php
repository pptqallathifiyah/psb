<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Psb_api_export_model extends CI_Model
{
    public function accepted_students()
    {
        $rows = $this->db->select('
                p.id AS source_registration_id, p.no_pendaftaran AS registration_number,
                p.status_pendaftaran, p.hasil_administrasi AS administrative_result,
                p.hasil_tes AS test_result, p.status_akhir AS final_status,
                p.tanggal_kirim AS submitted_at, p.tanggal_diterima AS accepted_at,
                p.created_at AS registration_created_at, p.updated_at AS registration_updated_at,
                cs.id AS source_candidate_id, cs.nisn, cs.nama_lengkap AS full_name,
                cs.email, cs.no_wa AS phone, cs.jenjang AS level,
                cs.created_at AS candidate_created_at, cs.updated_at AS candidate_updated_at,
                pp.tahun_ajaran AS academic_year, pp.gelombang AS admission_wave,
                b.nik, b.nomor_kk, b.tempat_lahir, b.tanggal_lahir, b.jenis_kelamin,
                b.agama, b.kewarganegaraan, b.anak_ke, b.jumlah_saudara, b.hobi, b.kebutuhan_khusus,
                a.alamat_jalan, a.rt, a.rw, a.desa_kelurahan, a.kecamatan,
                a.kabupaten_kota, a.provinsi, a.kode_pos,
                o.status_ayah, o.nama_ayah, o.tempat_lahir_ayah, o.tanggal_lahir_ayah,
                o.nik_ayah, o.pendidikan_ayah, o.pekerjaan_ayah, o.penghasilan_ayah, o.no_wa_ayah,
                o.status_ibu, o.nama_ibu, o.tempat_lahir_ibu, o.tanggal_lahir_ibu,
                o.nik_ibu, o.pendidikan_ibu, o.pekerjaan_ibu, o.penghasilan_ibu, o.no_wa_ibu,
                o.status_wali, o.nama_wali, o.hubungan_wali, o.tempat_lahir_wali,
                o.tanggal_lahir_wali, o.nik_wali, o.pendidikan_wali, o.pekerjaan_wali,
                o.penghasilan_wali, o.no_wa_wali,
                s.nama_sekolah, s.npsn, s.nsm, s.jenjang_sekolah, s.status_sekolah,
                s.kecamatan_sekolah, s.kabupaten_sekolah, s.provinsi_sekolah, s.tahun_lulus,
                du.status AS reenrollment_status, du.tanggal_kedatangan AS reenrollment_arrived_at,
                du.tanggal_selesai AS reenrollment_completed_at,
                GREATEST(
                    COALESCE(cs.updated_at, cs.created_at, \'1000-01-01 00:00:00\'),
                    COALESCE(p.updated_at, p.created_at, \'1000-01-01 00:00:00\'),
                    COALESCE(b.updated_at, b.created_at, \'1000-01-01 00:00:00\'),
                    COALESCE(a.updated_at, a.created_at, \'1000-01-01 00:00:00\'),
                    COALESCE(o.updated_at, o.created_at, \'1000-01-01 00:00:00\'),
                    COALESCE(s.updated_at, s.created_at, \'1000-01-01 00:00:00\'),
                    COALESCE(du.updated_at, du.created_at, \'1000-01-01 00:00:00\')
                ) AS source_updated_at
            ', false)
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id', 'inner')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id', 'inner')
            ->join('daftar_ulang du', "du.pendaftaran_id = p.id AND du.status = 'lengkap'", 'inner', false)
            ->join('biodata_santri b', 'b.pendaftaran_id = p.id', 'left')
            ->join('alamat_santri a', 'a.pendaftaran_id = p.id', 'left')
            ->join('data_orang_tua o', 'o.pendaftaran_id = p.id', 'left')
            ->join('data_sekolah_asal s', 's.pendaftaran_id = p.id', 'left')
            ->where('p.status_pendaftaran', 'selesai')
            ->where('p.hasil_administrasi', 'lolos')
            ->where('p.hasil_tes', 'lolos')
            ->where('p.status_akhir', 'diterima')
            ->order_by('p.id', 'ASC')
            ->get()->result_array();

        return array_map([$this, 'format_student'], $rows);
    }

    private function format_student(array $row)
    {
        $candidate = [
            'source_candidate_id' => (int) $row['source_candidate_id'], 'nisn' => (string) $row['nisn'],
            'full_name' => (string) $row['full_name'], 'email' => $row['email'], 'phone' => $row['phone'], 'level' => $row['level'],
        ];
        $registration = [
            'source_registration_id' => (int) $row['source_registration_id'],
            'registration_number' => $row['registration_number'], 'academic_year' => $row['academic_year'],
            'admission_wave' => (int) $row['admission_wave'], 'created_at' => $row['registration_created_at'],
            'submitted_at' => $row['submitted_at'], 'administrative_result' => $row['administrative_result'],
            'test_result' => $row['test_result'], 'final_status' => $row['final_status'], 'accepted_at' => $row['accepted_at'],
        ];
        $identity = [];
        foreach (['nik', 'nomor_kk', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'kewarganegaraan', 'anak_ke', 'jumlah_saudara', 'hobi', 'kebutuhan_khusus'] as $field) $identity[$field] = $row[$field];
        $address = [];
        foreach (['alamat_jalan', 'rt', 'rw', 'desa_kelurahan', 'kecamatan', 'kabupaten_kota', 'provinsi', 'kode_pos'] as $field) $address[$field] = $row[$field];
        $parents = [
            'father' => $this->parentData($row, 'ayah', ['status', 'nama', 'tempat_lahir', 'tanggal_lahir', 'nik', 'pendidikan', 'pekerjaan', 'penghasilan', 'no_wa']),
            'mother' => $this->parentData($row, 'ibu', ['status', 'nama', 'tempat_lahir', 'tanggal_lahir', 'nik', 'pendidikan', 'pekerjaan', 'penghasilan', 'no_wa']),
            'guardian' => [
                'status' => $row['status_wali'], 'full_name' => $row['nama_wali'], 'relationship' => $row['hubungan_wali'],
                'birth_place' => $row['tempat_lahir_wali'], 'birth_date' => $row['tanggal_lahir_wali'], 'nik' => $row['nik_wali'],
                'education' => $row['pendidikan_wali'], 'occupation' => $row['pekerjaan_wali'],
                'income' => $row['penghasilan_wali'], 'phone' => $row['no_wa_wali'],
            ],
        ];
        $school = [];
        foreach (['nama_sekolah', 'npsn', 'nsm', 'jenjang_sekolah', 'status_sekolah', 'kecamatan_sekolah', 'kabupaten_sekolah', 'provinsi_sekolah', 'tahun_lulus'] as $field) $school[$field] = $row[$field];
        return [
            'candidate' => $candidate, 'registration' => $registration, 'identity' => $identity,
            'address' => $address, 'parents' => $parents, 'origin_school' => $school,
            'reenrollment' => [
                'status' => $row['reenrollment_status'], 'arrived_at' => $row['reenrollment_arrived_at'],
                'completed_at' => $row['reenrollment_completed_at'],
            ],
            'source_updated_at' => $row['source_updated_at'],
        ];
    }

    private function parentData(array $row, string $suffix, array $fields)
    {
        $result = [];
        foreach ($fields as $field) {
            $key = $field . '_' . $suffix;
            $target = [
                'nama' => 'full_name', 'tempat_lahir' => 'birth_place', 'tanggal_lahir' => 'birth_date',
                'pendidikan' => 'education', 'pekerjaan' => 'occupation', 'penghasilan' => 'income', 'no_wa' => 'phone',
            ][$field] ?? $field;
            $result[$target] = $row[$key];
        }
        return $result;
    }
}
