<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Project_model extends CI_Model {
    
    function __construct()
    {
        parent::__construct();
    }  

    /* Get Data request */
    
    function getrequests()
    {
        return $this->db->query("SELECT a.*, b.status1, b.kode_user_updater1, b.nama_updater1, b.tgl_create1, b.status2, b.kode_user_updater2, b.nama_updater2, b.tgl_create2, b.status3, b.kode_user_updater3, b.nama_updater3, b.tgl_create3, b.status4, b.kode_user_updater4, b.nama_updater4, b.tgl_create4
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND YEAR(a.tgl_create) = YEAR(CURDATE())
            ORDER BY a.tgl_create DESC");
    }

    function getrequest($kode_request = "")
    {
        return $this->db->query("SELECT a.*, b.status1, b.kode_user_updater1, b.nama_updater1, b.tgl_create1, b.status2, b.kode_user_updater2, b.nama_updater2, b.tgl_create2, b.status3, b.kode_user_updater3, b.nama_updater3, b.tgl_create3, b.status4, b.kode_user_updater4, b.nama_updater4, b.tgl_create4
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND a.kode_request = '$kode_request'");
    }

    function getrequest_memo($kode_request = "")
    {
        return $this->db->query("SELECT b.file_name_memo, b.file_path_memo
            FROM tbl_usermgt a, tbl_usermgt_file_memo b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.file_memo_aktif  = '1'
            AND a.kode_request = '$kode_request'");
    }

    function getrequest_notin($kode_request = "")
    {
        return $this->db->query("SELECT b.file_name_notin, b.file_path_notin
            FROM tbl_usermgt a, tbl_usermgt_file_notin b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.file_notin_aktif  = '1'
            AND a.kode_request = '$kode_request'");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Count Request SA - NEW */
    function getcount_new()
    {
        return $this->db->query("SELECT count(*) as jml_new
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND b.status1 = 1
            AND b.status2 = 0
            AND YEAR(a.tgl_create) = YEAR(CURDATE())
            ORDER BY a.tgl_create DESC");
    }

    /* Count Request SA - ON PROCESS */
    function getcount_process()
    {
        return $this->db->query("SELECT count(*) as jml_process
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND b.status1 = 1
            AND b.status2 = 1
            AND b.status3 = 0
            AND YEAR(a.tgl_create) = YEAR(CURDATE())
            ORDER BY a.tgl_create DESC");
    }

    /* Count Request SA- Done */
    function getcount_done()
    {
        return $this->db->query("SELECT count(*) as jml_done
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND b.status1 = 1
            AND b.status2 = 1
            AND b.status3 = 1
            AND YEAR(a.tgl_create) = YEAR(CURDATE())
            ORDER BY a.tgl_create DESC");
    }

    /* Count Request SA - Over SLA */
    function getcount_oversla()
    {
        return $this->db->query("SELECT count(*) as jml_oversla
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND b.status3 = 0
            AND DATEDIFF(NOW(), a.tgl_create) > 7
            AND YEAR(a.tgl_create) = YEAR(CURDATE())
            ORDER BY a.tgl_create DESC");
    }

    /* Count Request SA - Monthly */
    function getcount_monthly()
    {
        return $this->db->query("SELECT count(*) as jml_monthly
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND YEAR(a.tgl_create) = YEAR(CURDATE())
            AND MONTH(a.tgl_create) = MONTH(CURDATE())
            ORDER BY a.tgl_create DESC");
    }

    /* Count Request SA - Yearly */
    function getcount_yearly()
    {
        return $this->db->query("SELECT count(*) as jml_yearly
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND YEAR(a.tgl_create) = YEAR(CURDATE())
            ORDER BY a.tgl_create DESC");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* List Request - Over SLA */

    function getrequest_oversla()
    {
        return $this->db->query("SELECT a.*, b.status1, b.kode_user_updater1, b.nama_updater1, b.tgl_create1, b.status2, b.kode_user_updater2, b.nama_updater2, b.tgl_create2, b.status3, b.kode_user_updater3, b.nama_updater3, b.tgl_create3, b.status4, b.kode_user_updater4, b.nama_updater4, b.tgl_create4, DATEDIFF(NOW(), a.tgl_create) as sla
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND b.status3 = 0
            AND DATEDIFF(NOW(), a.tgl_create) > 7
            ORDER BY a.tgl_create DESC");
    }

    /* List Request - NEW */

    function getrequest_new()
    {
        return $this->db->query("SELECT a.*, b.status1, b.kode_user_updater1, b.nama_updater1, b.tgl_create1, b.status2, b.kode_user_updater2, b.nama_updater2, b.tgl_create2, b.status3, b.kode_user_updater3, b.nama_updater3, b.tgl_create3, b.status4, b.kode_user_updater4, b.nama_updater4, b.tgl_create4
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND b.status1 = 1
            AND b.status2 = 0
            ORDER BY a.tgl_create DESC");
    }

    /* List Request - ON PROCESS */

    function getrequest_process()
    {
        return $this->db->query("SELECT a.*, b.status1, b.kode_user_updater1, b.nama_updater1, b.tgl_create1, b.status2, b.kode_user_updater2, b.nama_updater2, b.tgl_create2, b.status3, b.kode_user_updater3, b.nama_updater3, b.tgl_create3, b.status4, b.kode_user_updater4, b.nama_updater4, b.tgl_create4
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND b.status1 = 1
            AND b.status2 = 1
            AND b.status3 = 0
            ORDER BY a.tgl_create DESC");
    }

    /* List Request - Done */

    function getrequest_done()
    {
        return $this->db->query("SELECT a.*, b.status1, b.kode_user_updater1, b.nama_updater1, b.tgl_create1, b.status2, b.kode_user_updater2, b.nama_updater2, b.tgl_create2, b.status3, b.kode_user_updater3, b.nama_updater3, b.tgl_create3, b.status4, b.kode_user_updater4, b.nama_updater4, b.tgl_create4
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND b.status1 = 1
            AND b.status2 = 1
            AND b.status3 = 1
            ORDER BY a.tgl_create DESC");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Form Input - request */

    function get_max_request()
    {
        return $this->db->query("select count(id_request) as max from tbl_usermgt where substring(id_request,1,4) = year(now())");
    }

    function input_request($kode_request = "", $id_request = "", $kode_user = "", $npp = "", $nama_pegawai = "",  $kelompok = "", $posisi = "", $phone = "", $notin = "", $tgl_notin = "", $aplikasi1 = "", $aplikasi2 = "", $aplikasi3 = "", $aplikasi4 = "", $aplikasi5 = "", $creator = "", $nama_creator = "")
    {
        $this->db->set('kode_request',$kode_request);
        $this->db->set('id_request',$id_request);
        $this->db->set('kode_user',$kode_user);
        $this->db->set('npp',$npp);
        $this->db->set('nama_pegawai',$nama_pegawai);
        $this->db->set('kelompok',$kelompok);
        $this->db->set('posisi',$posisi);
        $this->db->set('phone',$phone);
        $this->db->set('no_notin',$notin);
        $this->db->set('tgl_notin',$tgl_notin);
        $this->db->set('aplikasi1',$aplikasi1);
        $this->db->set('aplikasi2',$aplikasi2);
        $this->db->set('aplikasi3',$aplikasi3);
        $this->db->set('aplikasi4',$aplikasi4);
        $this->db->set('aplikasi5',$aplikasi5);
        $this->db->set('tgl_create','now()',false);
        $this->db->set('creator',$creator);
        $this->db->set('creator_name',$nama_creator);
        $this->db->set('usermgt_aktif',"1");
        $this->db->insert('tbl_usermgt');
    }

    /* Form Input - Status */

    function get_max_status()
    {
        return $this->db->query("select max(kode_status) as max from tbl_usermgt_status");
    }

    function input_status1($kode_status = "", $kode_request = "", $id_request = "", $creator = "", $nama_creator = "")
    {
        $this->db->set('kode_status',$kode_status);
        $this->db->set('kode_request',$kode_request);
        $this->db->set('id_request',$id_request);
        $this->db->set('status1','1');
        $this->db->set('kode_user_updater1',$creator);
        $this->db->set('nama_updater1 ',$nama_creator);
        $this->db->set('tgl_create1','now()',false);
        $this->db->set('status_aktif',"1");
        $this->db->insert('tbl_usermgt_status');
    }

    /* Input - File Notin*/

    function get_max_file_notin()
    {
        return $this->db->query("select max(kode_file_notin) as max from tbl_usermgt_file_notin");
    }

    public function input_file_notin($kode_file_notin = "", $kode_request = "", $id_request = "", $file_name_notin = "", $file_ext_notin = "", $file_size_notin = "", $file_path_notin = "", $creator = "")
    {
		$this->db->set('kode_file_notin',$kode_file_notin);
         $this->db->set('kode_request',$kode_request);
         $this->db->set('id_request',$id_request);
         $this->db->set('file_name_notin',$file_name_notin);
         $this->db->set('file_ext_notin',$file_ext_notin);
         $this->db->set('file_size_notin',$file_size_notin);
         $this->db->set('file_path_notin',$file_path_notin);
         $this->db->set('created_time','now()',false);
         $this->db->set('created_by',$creator);
         $this->db->set('file_notin_aktif',"1");
         $this->db->insert('tbl_usermgt_file_notin');
	}

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Form Update - Memo & ITSD */

    function update_request($kode_request = "", $aplikasi1 = "", $aplikasi2 = "", $aplikasi3 = "", $aplikasi4 = "", $aplikasi5 = "", $no_memo = "", $tgl_memo = "", $editor = "", $nama_updater2 = "")
    {
        $this->db->where('kode_request',$kode_request);
        $this->db->set('aplikasi1',$aplikasi1);
        $this->db->set('aplikasi2',$aplikasi2);
        $this->db->set('aplikasi3',$aplikasi3);
        $this->db->set('aplikasi4',$aplikasi4);
        $this->db->set('aplikasi5',$aplikasi5);
        $this->db->set('no_memo',$no_memo);
        $this->db->set('tgl_memo',$tgl_memo);
        $this->db->set('tgl_ubah','now()',false);
        $this->db->set('editor',$editor);
        $this->db->set('editor_name',$nama_updater2);
        $this->db->update('tbl_usermgt');
        return false;
    }

    /* Update Status 2 */

    function update_status2($kode_request = "", $editor = "", $nama_updater2 = "")
    {
        $this->db->where('kode_request',$kode_request);
        $this->db->set('status2','1');
        $this->db->set('kode_user_updater2',$editor);
        $this->db->set('nama_updater2',$nama_updater2);
        $this->db->set('tgl_create2','now()',false);
        $this->db->update('tbl_usermgt_status');
        return false;
    }

    /* Input - File Memo*/

    function get_max_file_memo()
    {
        return $this->db->query("select max(kode_file_memo) as max from tbl_usermgt_file_memo");
    }

    public function input_file_memo($kode_file_memo = "", $kode_request = "", $file_name_memo = "", $file_ext_memo = "", $file_size_memo = "", $file_path_memo = "", $editor = "")
    {
		$this->db->set('kode_file_memo',$kode_file_memo);
         $this->db->set('kode_request',$kode_request);
         $this->db->set('file_name_memo',$file_name_memo);
         $this->db->set('file_ext_memo',$file_ext_memo);
         $this->db->set('file_size_memo',$file_size_memo);
         $this->db->set('file_path_memo',$file_path_memo);
         $this->db->set('created_time','now()',false);
         $this->db->set('created_by',$editor);
         $this->db->set('file_memo_aktif',"1");
         $this->db->insert('tbl_usermgt_file_memo');
	}

    /* Update Status 3 */

    function update_status3($kode_request = "", $editor = "", $nama_updater3 = "")
    {
        $this->db->where('kode_request',$kode_request);
        $this->db->set('status3','1');
        $this->db->set('kode_user_updater3',$editor);
        $this->db->set('nama_updater3',$nama_updater2);
        $this->db->set('tgl_create3','now()',false);
        $this->db->update('tbl_usermgt_status');
        return false;
    }

    function update_editor($kode_request = "", $editor = "", $nama_updater3 = "")
    {

        $this->db->where('kode_request',$kode_request);
        $this->db->set('editor',$editor);
        $this->db->set('editor_name',$nama_updater3);
        $this->db->update('tbl_usermgt');
        return false;
    }


    /* -------------------------------------------------------------------------------------------------------------- */

    /* Delete Data*/

    function delete($kode_request = "0", $editor = "", $nama_editor = "")
    {
        $this->db->where('kode_request',$kode_request);
        $this->db->set('editor',$editor);
        $this->db->set('editor_name',$nama_editor);
        $this->db->set('usermgt_aktif','0');
        $this->db->update('tbl_usermgt');
        return false;
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Pencarian Data */

    // Fetch records
    public function searchData($search_text="") 
    {
        return $this->db->query("SELECT a.*, b.status1, b.kode_user_updater1, b.nama_updater1, b.tgl_create1, b.status2, b.kode_user_updater2, b.nama_updater2, b.tgl_create2, b.status3, b.kode_user_updater3, b.nama_updater3, b.tgl_create3, b.status4, b.kode_user_updater4, b.nama_updater4, b.tgl_create4
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND a.nama_pegawai like '%$search_text%' 
            ORDER BY a.tgl_create DESC");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Export Data */

    function viewrequests($tgl_start = '', $tgl_end = '')
    {
        return $this->db->query("SELECT a.*, b.status1, b.kode_user_updater1, b.nama_updater1, b.tgl_create1, b.status2, b.kode_user_updater2, b.nama_updater2, b.tgl_create2, b.status3, b.kode_user_updater3, b.nama_updater3, b.tgl_create3, b.status4, b.kode_user_updater4, b.nama_updater4, b.tgl_create4
            FROM tbl_usermgt a, tbl_usermgt_status b
            WHERE a.kode_request=b.kode_request
            AND a.usermgt_aktif = '1'
            AND b.status_aktif  = '1'
            AND a.tgl_create BETWEEN '$tgl_start' AND '$tgl_end'
            ORDER BY a.tgl_create DESC");
    }

/* -------------------------------------------------------------------------------------------------------------- */

/* -------------------------------------------------------------------------------------------------------------- */

/* Synchronize NO SO*/

    function sync_acc_proyek_insert()
    {
        return $this->db->query("INSERT INTO acc_proyek
            (
                Tgl_Buat, No_Proyek, Nama_Proyek, Keterangan, ID_Pelanggan_Pelanggan, Nama_Pelanggan, Nama_Manajer, Tgl_Mulai,Tgl_Selesai, Selesai, No_Kontrak, Nama_Kontak, kode_so
            )
            SELECT a.*,MD5(a.No_Proyek) AS kode_so
            FROM temp_acc_proyek a
            WHERE NOT EXISTS (SELECT 1 FROM acc_proyek b WHERE TRIM(a.No_Proyek) = TRIM(b.No_Proyek))
        ");
    }

    function sync_acc_proyek_update()
    {
        return $this->db->query("UPDATE acc_proyek a 
            LEFT JOIN acc_pesjul b ON a.No_Proyek=b.No_Proyek
            LEFT JOIN acc_fakjul c ON a.No_Proyek=c.No_Proyek
            LEFT JOIN tracker_mks d ON a.No_Proyek=d.SO
            LEFT JOIN lib_milestone e ON d.Milestone=e.milestone
            LEFT JOIN temp_acc_proyek f ON TRIM(a.No_Proyek) = TRIM(f.No_Proyek)
            SET 
                a.Tgl_Buat = f.Tgl_Buat, 
                a.No_Proyek = f.No_Proyek, 
                a.Nama_Proyek = f.Nama_Proyek, 
                a.Keterangan = f.Keterangan, 
                a.ID_Pelanggan_Pelanggan = f.ID_Pelanggan_Pelanggan, 
                a.Nama_Pelanggan = f.Nama_Pelanggan, 
                a.Nama_Manajer = f.Nama_Manajer, 
                a.Tgl_Mulai = f.Tgl_Mulai,
                a.Tgl_Selesai = f.Tgl_Selesai, 
                a.Selesai = f.Selesai, 
                a.No_Kontrak = f.No_Kontrak, 
                a.Nama_Kontak = f.Nama_Kontak, 
                a.kode_so = MD5(a.No_Proyek),
                a.edisi =
            CASE
                WHEN a.Tgl_Buat='' THEN ''
                WHEN YEAR(c.Tgl_Buat)=YEAR(now()) THEN YEAR(now())
                WHEN b.Status='Menunggu diproses' OR b.Status='Sebagian diproses' OR e.id_num<50 THEN YEAR(now())
                WHEN YEAR(a.Tgl_Buat)=YEAR(now()) THEN YEAR(now())
                WHEN YEAR(c.Tgl_Buat)>YEAR(a.Tgl_Buat) THEN YEAR(c.Tgl_Buat)
                ELSE YEAR(a.Tgl_Buat)
            END;
            ");
    }

    function sync_acc_pesjul_insert()
    {
        return $this->db->query("INSERT INTO acc_pesjul
            (
                Tgl_Buat, No_Proyek, Pelanggan, DPP, Status, Pembuat, No_Invoice, Tgl_Invoice, Tgl_Bayar, Total_Incl_Tax, Total_Excl_Tax, Belum_lunas, kode_so
            )
            SELECT a.*,MD5(a.No_Proyek) AS kode_so
            FROM temp_acc_pesjul a
            WHERE NOT EXISTS (SELECT 1 FROM acc_pesjul b WHERE TRIM(a.No_Proyek) = TRIM(b.No_Proyek));
            ");
    }

    function sync_acc_pesjul_update()
    {
        return $this->db->query("UPDATE acc_pesjul a
            LEFT JOIN temp_acc_pesjul b ON TRIM(a.No_Proyek) = TRIM(b.No_Proyek)
            SET 
                a.Tgl_Buat = b.Tgl_Buat,
                a.Pelanggan = b.Pelanggan,
                a.DPP = b.DPP,
                a.Status = b.Status,
                a.Pembuat = b.Pembuat,
                a.No_Invoice = b.No_Invoice,
                a.Tgl_Invoice = b.Tgl_Invoice,
                a.Tgl_Bayar = b.Tgl_Bayar,
                a.Total_Incl_Tax = b.Total_Incl_Tax,
                a.Total_Excl_Tax = b.Total_Excl_Tax,
                a.Belum_lunas = b.Belum_lunas,
                a.kode_so = MD5(a.No_Proyek)
            WHERE b.No_Proyek IS NOT NULL;
            ");
    }

    function sync_acc_fakjul_insert()
    {
        return $this->db->query("INSERT INTO acc_fakjul
            (
                No_Proyek, No_Invoice, Tgl_Buat, ID_Pelanggan_Pelanggan, Nama_Pelanggan, Tgl_Pengiriman, Belum_lunas, Tgl_Terakhir_Bayar, Total, Selesai_Proyek_Utama, Penjualan, Pembuat_Data, kode_so
            )
            SELECT a.*,MD5(a.No_Proyek) AS kode_so
            FROM temp_acc_fakjul a
            WHERE NOT EXISTS (SELECT 1 FROM acc_fakjul b WHERE TRIM(a.No_Invoice) = TRIM(b.No_Invoice));
            ");
    }

    function sync_acc_fakjul_update()
    {
        return $this->db->query("UPDATE acc_fakjul a
            LEFT JOIN temp_acc_fakjul b ON TRIM(a.No_Invoice) = TRIM(b.No_Invoice)
            SET 
                a.No_Proyek = b.No_Proyek, 
                a.No_Invoice = b.No_Invoice, 
                a.Tgl_Buat = b.Tgl_Buat, 
                a.ID_Pelanggan_Pelanggan = b.ID_Pelanggan_Pelanggan, 
                a.Nama_Pelanggan = b.Nama_Pelanggan, 
                a.Tgl_Pengiriman = b.Tgl_Pengiriman, 
                a.Belum_lunas = b.Belum_lunas, 
                a.Tgl_Terakhir_Bayar = b.Tgl_Terakhir_Bayar, 
                a.Total = b.Total, 
                a.Selesai_Proyek_Utama = b.Selesai_Proyek_Utama, 
                a.Penjualan = b.Penjualan, 
                a.Pembuat_Data = b.Pembuat_Data, 
                a.kode_so = MD5(a.No_Proyek)
            WHERE b.No_Proyek IS NOT NULL;
            ");
    }
    
    function sync_acc_pesbel_insert()
    {
        return $this->db->query("INSERT INTO acc_pesbel
            (
                No_Proyek, Nama_Proyek, Tanggal, Tahun, Bulan, Nomor_PO, ID_Pemasok, Pemasok, Kategori_Pemasok, Total, PPh, Status_Pesanan_Pembelian, Pembuat_Data, kode_so, akun 
            )
            SELECT a.*,MD5(a.No_Proyek) AS kode_so,
            CASE
                WHEN PPh > 0 THEN 'JASA'
                ELSE 'MATERIAL'
            END AS akun
            FROM temp_acc_pesbel a
            WHERE NOT EXISTS (SELECT 1 FROM acc_pesbel b WHERE TRIM(a.Nomor_PO) = TRIM(b.Nomor_PO));
            ");
    }

    function sync_acc_pesbel_update()
    {
        return $this->db->query("UPDATE acc_pesbel a
            LEFT JOIN temp_acc_pesbel b ON TRIM(a.Nomor_PO) = TRIM(b.Nomor_PO)
            SET 
                a.No_Proyek = b.No_Proyek,
                a.Nama_Proyek = b.Nama_Proyek,
                a.Tanggal = b.Tanggal,
                a.Tahun = b.Tahun,
                a.Bulan = b.Bulan,
                a.Nomor_PO = b.Nomor_PO,
                a.ID_Pemasok = b.ID_Pemasok,
                a.Pemasok = b.Pemasok,
                a.Kategori_Pemasok = b.Kategori_Pemasok,
                a.Total = b.Total,
                a.PPh = b.PPh,
                a.Status_Pesanan_Pembelian = b.Status_Pesanan_Pembelian,
                a.Pembuat_Data = b.Pembuat_Data,
                a.kode_so = MD5(a.No_Proyek),
                a.akun = 
                CASE
                    WHEN b.PPh > 0 THEN 'Jasa'
                    ELSE 'Material'
                END
            WHERE b.Nomor_PO IS NOT NULL;
            ");
    }

    function sync_acc_fakbel_insert()
    {
        return $this->db->query("INSERT INTO acc_fakbel
            (
                No_Proyek, No_PO_Mitra, No_Faktur, Tanggal, Pemasok, Keterangan, Tgl_Bayar_Faktur, Status_Faktur, Sub_Total_Faktur, PPh, PPN, Total_Faktur, Pembayaran, Retur_Faktur_Pembelian, Utang_Faktur_Pembelian, kode_so, akun
            )
            SELECT a.*,MD5(a.No_Proyek) AS kode_so,
            CASE
                WHEN PPh > 1 THEN 'Jasa'
                ELSE 'Material'
            END AS akun
            FROM temp_acc_fakbel a
            WHERE NOT EXISTS (SELECT 1 FROM acc_fakbel b WHERE TRIM(a.No_Faktur) = TRIM(b.No_Faktur));
            ");
    }

    function sync_acc_fakbel_update()
    {
        return $this->db->query("UPDATE acc_fakbel a
            LEFT JOIN temp_acc_fakbel b ON TRIM(a.No_Faktur) = TRIM(b.No_Faktur)
            SET 
                a.No_Proyek = b.No_Proyek, 
                a.No_PO_Mitra = b.No_PO_Mitra, 
                a.No_Faktur = b.No_Faktur, 
                a.Tanggal = b.Tanggal, 
                a.Pemasok = b.Pemasok, 
                a.Keterangan = b.Keterangan, 
                a.Tgl_Bayar_Faktur = b.Tgl_Bayar_Faktur, 
                a.Status_Faktur = b.Status_Faktur, 
                a.Sub_Total_Faktur = b.Sub_Total_Faktur, 
                a.PPh = b.PPh, 
                a.PPN = b.PPN, 
                a.Total_Faktur = b.Total_Faktur, 
                a.Pembayaran = b.Pembayaran, 
                a.Retur_Faktur_Pembelian = b.Retur_Faktur_Pembelian, 
                a.Utang_Faktur_Pembelian = b.Utang_Faktur_Pembelian, 
                a.kode_so = MD5(a.No_Proyek),
                a.akun = 
                CASE
                    WHEN b.PPh > 1 THEN 'Jasa'
                    ELSE 'Material'
                END
            WHERE b.No_Proyek IS NOT NULL;
            ");
    }

    function sync_acc_bebanops_insert()
    {
        return $this->db->query("INSERT INTO acc_bebanops
            (
                Tanggal, No_Proyek, Nama_Perkiraan, Keterangan_Jurnal, Debit, no_bukti, kode_so
            )
            SELECT a.*, MD5(a.No_Proyek) AS kode_so
            FROM temp_acc_bebanops a
            WHERE NOT EXISTS (SELECT 1 FROM acc_bebanops b WHERE a.no_bukti = b.no_bukti);
            ");
    }

    function sync_acc_bebanops_update()
    {
        return $this->db->query("UPDATE acc_bebanops a
            LEFT JOIN temp_acc_bebanops b ON a.no_bukti = b.no_bukti
            SET 
                a.Tanggal = b.Tanggal,
                a.No_Proyek = b.No_Proyek,
                a.Nama_Perkiraan = b.Nama_Perkiraan,
                a.Keterangan_Jurnal = b.Keterangan_Jurnal,
                a.Debit = b.Debit,
                a.no_bukti = b.no_bukti,
                a.kode_so = MD5(a.No_Proyek)
            WHERE b.No_Proyek IS NOT NULL;
            ");
    }

    function sync_acc_tracker_mks_insert()
    {
        return $this->db->query("INSERT INTO tracker_mks
            (
                SO, Project, Client, Area, kode_so
            )
            SELECT a.No_Proyek, a.Nama_Proyek, a.Nama_Pelanggan, a.Nama_Manajer, MD5(a.No_Proyek) AS kode_so
            FROM temp_acc_proyek a, acc_proyek b
            WHERE TRIM(a.No_Proyek) = TRIM(b.No_Proyek)
            AND b.edisi = YEAR(NOW())
			AND NOT EXISTS (SELECT 1 FROM tracker_mks c WHERE TRIM(a.No_Proyek) = TRIM(c.SO));
            ");
    }

    function sync_acc_tracker_mks_update()
    {
        return $this->db->query("UPDATE tracker_mks a
            LEFT JOIN temp_acc_proyek b ON TRIM(a.SO) = TRIM(b.No_Proyek)
            SET 
                a.SO = b.No_Proyek,
                a.Project = b.Nama_Proyek,
                a.Client = b.Nama_Pelanggan,
                a.Area = b.Nama_Manajer,
                a.kode_so = MD5(b.No_Proyek)
            WHERE b.No_Proyek IS NOT NULL;
            ");
    }

    function sync_acc_tracker_budgeting_insert()
    {
        return $this->db->query("INSERT INTO tracker_budgeting
            (
                No_Proyek, kode_so
            )
            SELECT a.No_Proyek, MD5(a.No_Proyek) AS kode_so
            FROM temp_acc_proyek a, acc_proyek b
            WHERE TRIM(a.No_Proyek) = TRIM(b.No_Proyek)
            AND b.edisi = YEAR(NOW())
			AND NOT EXISTS (SELECT 1 FROM tracker_budgeting c WHERE TRIM(a.No_Proyek) = TRIM(c.No_Proyek));
            ");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Get Data Projects */

    function getproject($kode_so = "")
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
            b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            WHERE a.edisi = year(now())
            AND a.kode_so = '$kode_so'");
    }
    
    function getprojects_edisi_now()
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
            b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
            c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            ORDER BY a.Tgl_Buat ASC");
    }

    function getprojects_pemodal()
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.Tgl_Buat, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
            b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
            c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND a.No_Kontrak NOT IN ('','SUBKON')
            ORDER BY a.Tgl_Buat ASC;");
    }

    function countprojects_pemodal()
    {
        return $this->db->query("SELECT CONCAT(a.No_Kontrak,' ',a.Nama_Kontak) AS pemodal, SUM(c.DPP) AS PHS, COUNT(a.No_Proyek) AS SO
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
         	AND b.status IN ('PIP')
            AND a.No_Kontrak NOT IN ('','SUBKON')
            GROUP BY a.No_Kontrak
            ORDER BY a.Tgl_Buat ASC");
    }

    function getprojects_inhouse()
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.Tgl_Buat, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
            b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
            c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND b.status IN ('PIP')
            AND a.No_Kontrak IN ('')
            ORDER BY a.Tgl_Buat ASC");
    }

    function countprojects_inhouse()
    {
        return $this->db->query("SELECT b.Area, SUM(c.DPP) AS PHS, COUNT(a.No_Proyek) AS SO
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND b.status IN ('PIP')
            AND a.No_Kontrak IN ('')
            GROUP BY b.Area
            ORDER BY b.Area ASC");
    }

    function getprojects_subkon()
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.Tgl_Buat, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
            b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
            c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND b.status IN ('PIP')
            AND a.No_Kontrak IN ('SUBKON')
            ORDER BY a.Tgl_Buat ASC");
    }

    function countprojects_subkon()
    {
        return $this->db->query("SELECT b.Area, SUM(c.DPP) AS PHS, COUNT(a.No_Proyek) AS SO
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND b.status IN ('PIP')
            AND a.No_Kontrak IN ('SUBKON')
            GROUP BY b.Area
            ORDER BY b.Area ASC");
    }

    function getprojects_anomali()
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.Tgl_Buat, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
            b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
            c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul,
            d.Status_Pesanan_Pembelian AS status_pesbel
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            LEFT JOIN acc_pesbel d ON a.kode_so = d.kode_so
            WHERE a.edisi = year(now())
            AND b.status = 'PIP'
            AND (c.Status IS NULL
			OR d.Status_Pesanan_Pembelian IS NULL)
            ORDER BY a.Tgl_Buat ASC;");
    }

    function countprojects_anomali()
    {
        return $this->db->query("SELECT b.Area, SUM(c.DPP) AS PHS, COUNT(a.No_Proyek) AS SO
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            LEFT JOIN acc_pesbel d ON a.kode_so = d.kode_so
            WHERE a.edisi = year(now())
            AND b.status = 'PIP'
            AND (c.Status IS NULL
			OR d.Status_Pesanan_Pembelian IS NULL)
            GROUP BY b.Area
            ORDER BY b.Area ASC;");
    }

    function getprojects_init_thismonth()
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.Tgl_Buat, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
            b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
			c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND c.Status IN ('')
            AND DAY(c.Tgl_Buat) >= 1
            AND DAY(c.Tgl_Buat) <= 31
            AND MONTH(c.Tgl_Buat) = MONTH(NOW())
            ORDER BY a.Tgl_Buat ASC");
    }

    function countprojects_init_thismonth()
    {
        return $this->db->query("SELECT b.Area, SUM(c.DPP) AS PHS, COUNT(a.No_Proyek) AS SO
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND c.Status IN ('')
            AND DAY(c.Tgl_Buat) >= 1
            AND DAY(c.Tgl_Buat) <= 31
            AND MONTH(c.Tgl_Buat) = MONTH(NOW())
            ORDER BY a.Tgl_Buat ASC");
    }

    function getprojects_in_progress()
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.Tgl_Buat, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
			b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
			c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND c.Status LIKE '%diproses'
            AND b.status IN ('PIP')
            AND a.Nama_Proyek NOT LIKE '%Surge%'
            ORDER BY a.Tgl_Buat ASC");
    }

    function countprojects_in_progress()
    {
        return $this->db->query("SELECT b.Area, SUM(c.DPP) AS PHS, COUNT(a.No_Proyek) AS SO
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND c.Status LIKE '%diproses'
            AND b.status IN ('PIP')
            AND a.Nama_Proyek NOT LIKE '%Surge%'
            GROUP BY b.Area
            ORDER BY b.Area ASC");
    }

    function getprojects_closed_thismonth()
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.Tgl_Buat, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
			b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
			c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND c.Status NOT IN ('','PIP')
            AND DAY(c.Tgl_Buat) >= 1
            AND DAY(c.Tgl_Buat) <= 31
            AND MONTH(c.Tgl_Buat)-3 = MONTH(NOW())-3
            AND YEAR(c.Tgl_Buat) = YEAR(NOW())
            ORDER BY a.Tgl_Buat ASC;");
    }

    function countprojects_closed_thismonth()
    {
        return $this->db->query("SELECT b.Area, SUM(c.DPP) AS PHS, COUNT(a.No_Proyek) AS SO
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND c.Status NOT IN ('','PIP')
            AND DAY(c.Tgl_Buat) >= 1
            AND DAY(c.Tgl_Buat) <= 31
            AND MONTH(c.Tgl_Buat)-3 = MONTH(NOW())-3
            AND YEAR(c.Tgl_Buat) = YEAR(NOW())
            GROUP BY b.Area
            ORDER BY b.Area ASC");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Pencarian Data */

    // Fetch records
    public function searchProject($search_text="") 
    {
        return $this->db->query("SELECT a.kode_so, a.edisi, a.No_Proyek, a.Nama_Proyek, a.No_Kontrak AS pemodal, a.Nama_Kontak AS ket_pemodal, 
            b.Jenis_Pekerjaan, b.Area, b.Milestone, b.Skala, b.status,
            c.Tgl_Buat AS tglbuat_pesjul, c.DPP, c.Status AS status_pesjul
            FROM acc_proyek a
            LEFT JOIN tracker_mks b ON a.kode_so = b.kode_so
            LEFT JOIN acc_pesjul c ON a.kode_so = c.kode_so
            WHERE a.edisi = year(now())
            AND (a.Nama_Proyek like '%$search_text%' OR a.No_Proyek like '%$search_text%')
            ORDER BY a.Tgl_Buat DESC");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Get Data Detail Project */

    function getaccproyek($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
            edisi as accpro_edisi, 
            Tgl_Buat as accpro_tglbuat, 
            No_Proyek as accpro_noproyek, 
            Nama_Proyek  as accpro_namaproyek,
            ID_Pelanggan_Pelanggan  as accpro_idpelanggan,
            Nama_Pelanggan as accpro_idpelanggan,
            Nama_Manajer as accpro_area,
            Tgl_Mulai as accpro_tglmulai,
            Tgl_Selesai as accpro_tglselesai,
            Selesai as accpro_selesai,
            No_Kontrak as accpro_pemodal,
            Nama_Kontak as accpro_ketpemodal
            FROM acc_proyek
            WHERE kode_so = '$kode_so'");
    }

    function getaccpesjul($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
            Tgl_Buat as accpesjul_tglbuat, 
            No_Proyek as accpesjul_noproyek,
            Pelanggan as accpesjul_pelanggan,
            DPP as accpesjul_dpp,
            Status as accpesjul_status,
            Pembuat as accpesjul_pembuat, 
            No_Invoice as accpesjul_noinvoice,
            Tgl_Invoice as accpesjul_tglinvoice,
            Tgl_Bayar as accpesjul_tglbayar,
            Total_Incl_Tax as accpesjul_totalincltax,
            Total_Excl_Tax as accpesjul_totalexcltax,
            Belum_lunas as accpesjul_belumlunas
            FROM acc_pesjul
            WHERE kode_so = '$kode_so'");
    }

    function countaccpesjul($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
			No_Proyek as accpesjul_noproyek,
            SUM(DISTINCT DPP) AS accpesjul_total_sum
            FROM acc_pesjul
            WHERE kode_so = '$kode_so'");
    }

    function getaccfakjul($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
            No_Proyek as accfakjul_noproyek,
            No_Invoice as accfakjul_noinvoice,
            Tgl_Buat as accfakjul_tglbuat,
            ID_Pelanggan_Pelanggan as accfakjul_idpelanggan,
            Nama_Pelanggan as accfakjul_namapelanggan,
            Tgl_Pengiriman as accfakjul_tglpengiriman,
            Belum_lunas as accfakjul_belumlunas,
            Tgl_Terakhir_Bayar as accfakjul_tglterakhirbayar,
            Total as accfakjul_total,
            Selesai_Proyek_Utama as accfakjul_selesaiproyekutama,
            Penjualan as accfakjul_penjualan,
            Pembuat_Data as accfakjul_pembuatdata
            FROM acc_fakjul
            WHERE kode_so = '$kode_so'");
    }

    function getaccpesbel($kode_so = "")
    {
        return $this->db->query("SELECT DISTINCT
            kode_so, 
            akun as accpesbel_akun,
            No_Proyek as accpesbel_noproyek,
            Nama_Proyek as accpesbel_namaproyek,
            Tanggal as accpesbel_tanggal,
            Tahun as accpesbel_tahun,
            Bulan as accpesbel_bulan,
            Nomor_PO as accpesbel_nomorpo, 
            ID_Pemasok as accpesbel_idpemasok,
            Pemasok as accpesbel_pemasok,
            Kategori_Pemasok as accpesbel_kategoripemasok,
            Total as accpesbel_total,
            PPh as accpesbel_pph,
            Status_Pesanan_Pembelian as accpesbel_status,
            Pembuat_Data as accpesbel_pembuatdata
            FROM acc_pesbel
            WHERE kode_so = '$kode_so'");
    }

    function countaccpesbel($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so as accpesbel_kode_so, 
			No_Proyek as accpesbel_noproyek,
            SUM(DISTINCT Total) AS accpesbel_total_sum,
            SUM(DISTINCT PPh) AS accpesbel_pph_sum,
            SUM(DISTINCT Total)-SUM(DISTINCT PPh) AS accpesbel_bayar_sum
            FROM acc_pesbel
            WHERE kode_so = '$kode_so'");
    }

    function getaccfakbel($kode_so = "")
    {
        return $this->db->query("SELECT DISTINCT
            kode_so, 
            akun as accfakbel_akun,
            No_Proyek as accfakbel_noproyek,
            No_PO_Mitra as accfakbel_no_po_mitra,
            No_Faktur as accfakbel_no_faktur,
            Tanggal as accfakbel_tanggal,
            Pemasok as accfakbel_pemasok,
            Keterangan as accfakbel_keterangan,
            Tgl_Bayar_Faktur as accfakbel_tglbayar,
            Status_Faktur as accfakbel_status,
            Sub_Total_Faktur as accfakbel_subtotal,
            PPh as accfakbel_pph,
            PPN as accfakbel_ppn,
            Total_Faktur as accfakbel_total,
            Pembayaran as accfakbel_pembayaran,
            Retur_Faktur_Pembelian as accfakbel_retur,
            Utang_Faktur_Pembelian as accfakbel_utang
            FROM acc_fakbel
            WHERE kode_so = '$kode_so'
            ORDER BY No_Faktur ASC");
    }

    function countaccfakbel($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
			No_Proyek as accfakbel_noproyek,
            SUM(Total_Faktur) as accfakbel_total_faktur_sum,
            SUM(Pembayaran) as accfakbel_pembayaran_sum,
            SUM(Retur_Faktur_Pembelian) as accfakbel_retur_sum,
            SUM(Utang_Faktur_Pembelian) as accfakbel_utang_sum
            FROM acc_fakbel
            WHERE kode_so = '$kode_so'");
    }

    function countaccfakbel_material($kode_so = "")
    {
        return $this->db->query("SELECT DISTINCT
            kode_so, 
			No_Proyek as accfakbel_noproyek,
            SUM(DISTINCT Total_Faktur) as accfakbel_total_faktur_sum,
            SUM(DISTINCT Pembayaran) as accfakbel_pembayaran_sum,
            SUM(DISTINCT Retur_Faktur_Pembelian) as accfakbel_retur_sum,
            SUM(DISTINCT Utang_Faktur_Pembelian) as accfakbel_utang_sum
            FROM acc_fakbel
            WHERE kode_so = '$kode_so'
            AND AKUN = 'Material'");
    }

    function countaccfakbel_jasa($kode_so = "")
    {
        return $this->db->query("SELECT DISTINCT
            kode_so, 
			No_Proyek as accfakbel_noproyek,
            SUM(Total_Faktur) as accfakbel_total_faktur_sum,
            SUM(Pembayaran) as accfakbel_pembayaran_sum,
            SUM(Retur_Faktur_Pembelian) as accfakbel_retur_sum,
            SUM(Utang_Faktur_Pembelian) as accfakbel_utang_sum
            FROM acc_fakbel
            WHERE kode_so = '$kode_so'
            AND AKUN = 'Jasa'");
    }

    function getaccbebanops($kode_so = "")
    {
        return $this->db->query("SELECT DISTINCT
            kode_so, 
            no_bukti as accbebanops_no_bukti,
            Tanggal as accbebanops_tanggal,
            No_Proyek as accbebanops_noproyek,
            Nama_Perkiraan as accbebanops_namaperkiraan,
            Keterangan_Jurnal as accbebanops_keteranganjurnal,
            Debit as accbebanops_debit
            FROM acc_bebanops
            WHERE kode_so = '$kode_so'");
    }

    function countaccbebanops($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
			No_Proyek as accbebanops_noproyek,
            SUM(Debit) as accbebanops_debit_sum
            FROM acc_bebanops 
            WHERE kode_so = '$kode_so'");
    }

    function gettrackermks($kode_so = "")
    {
        return $this->db->query("SELECT *
            FROM tracker_mks
            WHERE kode_so = '$kode_so'");
    }

    function gettrackermilestone($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
            no_proyek as trackermilestone_noproyek,
            id_num as trackermilestone_id_num, 
            milestone as trackermilestone_milestone, 
            timestamp as trackermilestone_timestamp, 
            kode_user as trackermilestone_kode_user, 
            creator as trackermilestone_creator
            FROM tracker_milestone
            WHERE kode_so = '$kode_so'
            ORDER BY id_milestone DESC");
    }

    function gettrackermilestone_top3($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
            no_proyek as trackermilestone_noproyek,
            id_num as trackermilestone_id_num, 
            milestone as trackermilestone_milestone, 
            timestamp as trackermilestone_timestamp, 
            kode_user as trackermilestone_kode_user, 
            creator as trackermilestone_creator
            FROM tracker_milestone
            WHERE kode_so = '$kode_so'
            ORDER BY timestamp DESC
            LIMIT 3");
    }

    function gettrackernotes($kode_so = "")
    {
        return $this->db->query("SELECT 
            kode_so, 
            no_proyek as trackernotes_noproyek, 
            notes as trackernotes_note, 
            timestamp as trackernotes_timestamp, 
            kode_user as trackernotes_kode_user, 
            creator as trackernotes_creator
            FROM tracker_notes
            WHERE kode_so = '$kode_so'");
    }

    function getproactivities_top1($kode_so = "")
    {
        return $this->db->query("SELECT MAX(TIMESTAMP) AS timestamp, type_activity, desc_activity, username
            FROM tbl_users_aktifitas 
            WHERE (url_seg2 like '%Update%' OR url_seg2 like '%Input%')
            AND url_seg3 = '$kode_so'
            LIMIT 1");
    }

    function getproactivities_top3($kode_so = "")
    {
        return $this->db->query("SELECT MAX(TIMESTAMP) AS timestamp, type_activity, desc_activity, username
            FROM tbl_users_aktifitas 
            WHERE url_seg3 = '$kode_so'
            LIMIT 3");
    }

    function getproactivities_all($kode_so = "")
    {
        return $this->db->query("SELECT max(a.timestamp) AS timestamp, a.type_activity, a.desc_activity, b.nama_lengkap
            FROM tbl_users_aktifitas a, tbl_users b
            WHERE a.kode_user=b.kode_user
			AND a.url_seg3 = '$kode_so'
            GROUP BY a.type_activity, a.desc_activity, b.nama_lengkap
            ORDER BY max(a.timestamp) DESC");
    }

    function gettracker_milestone($kode_so = "")
    {
        return $this->db->query("SELECT *
            FROM tracker_milestone
            WHERE kode_so = '$kode_so'");
    }

    function gettracker_rab($kode_so = "")
    {
        return $this->db->query("SELECT *
            FROM tracker_budgeting
            WHERE kode_so = '$kode_so'");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Get Data Library */

    function getlibrary_milestone()
    {
        return $this->db->query("SELECT *
            FROM lib_milestone
            WHERE aktif = 1
            ORDER BY id_num ASC");
    }

    /* -------------------------------------------------------------------------------------------------------------- */

    /* Insert & Update Data */

    function insert_rab($no_proyek = "", $kode_so = "", $phs = "", $hpp_material = "", $hpp_jasa = "", $beban_ops = "", $kode_user = "", $creator = "")
    {
        $data = array(
            'no_proyek' => $no_proyek,
            'kode_so' => $kode_so,
            'phs_awal' => $phs,
            'hpp_material_awal' => $hpp_material,
            'hpp_jasa_awal' => $hpp_jasa,
            'beban_ops_awal' => $beban_ops,
            'timestamp_rab_awal' => date('Y-m-d H:i:s'),
            'kode_user_creator' => $kode_user,
            'creator' => $creator
        );

        return $this->db->insert('tracker_budgeting', $data);
    }

    function update_rab($kode_so = "", $phs = "", $hpp_material = "", $hpp_jasa = "", $beban_ops = "", $kode_user = "", $editor = "")
    {
        $this->db->where('kode_so', $kode_so);
        $this->db->set('phs_awal', $phs);
        $this->db->set('hpp_material_awal',$hpp_material);
        $this->db->set('hpp_jasa_awal',$hpp_jasa);
        $this->db->set('beban_ops_awal',$beban_ops);
        $this->db->set('timestamp_rab_aktual',date('Y-m-d H:i:s'));
        $this->db->set('kode_user_editor',$kode_user);
        $this->db->set('editor',$editor);
        $this->db->update('tracker_budgeting');
        return false;
    }

    function insert_milestone($no_proyek = "", $kode_so = "", $id_num = "", $skala = "", $milestone = "", $kode_user = "", $creator = "")
    {
        $data = array(
            'no_proyek' => $no_proyek,
            'kode_so' => $kode_so,
            'id_num' => $id_num,
            'skala' => $skala,
            'milestone' => $milestone,
            'timestamp' => date('Y-m-d H:i:s'),
            'kode_user' => $kode_user,
            'creator' => $creator
        );

        return $this->db->insert('tracker_milestone', $data);
    }

    function update_tracker_milestone($kode_so = "", $id_num = "", $skala = "", $status = "", $milestone = "")
    {
        $this->db->where('kode_so', $kode_so);
        $this->db->set('id_num', $id_num);
        $this->db->set('skala',$skala);
        $this->db->set('status',$status);
        $this->db->set('milestone',$milestone);
        $this->db->update('tracker_mks');
        return false;
    }

    /* -------------------------------------------------------------------------------------------------------------- */

}
?>
