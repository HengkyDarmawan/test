<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// PINDAHKAN KE SINI (Paling atas)
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Tidak perlu load library lagi karena sudah di autoload.php
    }

    public function index() {
        $data['data_import'] = $this->db->get('import')->result();
        $this->load->view('header', $data);
        $this->load->view('home', $data);
        $this->load->view('footer', $data);
    }

    public function proses_upload() {
        // RAM 16GB kamu sangat lega, kita beri limit 512MB
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        if (!isset($_FILES['excel_file']['name'])) {
            redirect('home');
        }

        $file = $_FILES['excel_file']['tmp_name'];

        try {
            // Jika baris ini masih error, berarti folder vendor belum ter-load
            $reader = IOFactory::createReaderForFile($file);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($file);
            $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

            $data_final = [];
            foreach ($sheetData as $i => $row) {
                if ($i == 1) continue; 

                $kode = trim($row['A']);
                if (empty($kode)) continue;

                // Konversi data Excel agar masuk ke DB dengan tipe numerik
                $pembeli  = (int) str_replace(['.', ','], '', $row['V']);
                $produk   = (int) str_replace(['.', ','], '', $row['W']);
                $harga    = (float) str_replace(['.', ','], '', $row['X']);
                $konversi = (float) str_replace(['%', ','], ['', '.'], $row['Y']);

                if (isset($data_final[$kode])) {
                    $data_final[$kode]['total_pembeli_siap']   += $pembeli;
                    $data_final[$kode]['total_produk_siap']    += $produk;
                    $data_final[$kode]['total_penjualan_siap'] += $harga;
                } else {
                    $data_final[$kode] = [
                        'kode_produk'           => $kode,
                        'nama_produk'           => $row['B'],
                        'total_pembeli_siap'    => $pembeli,
                        'total_produk_siap'     => $produk,
                        'total_penjualan_siap'  => $harga,
                        'tingkat_konversi_siap' => $konversi
                    ];
                }
            }

            if (!empty($data_final)) {
                $this->db->insert_batch('import', array_values($data_final));
                $this->session->set_flashdata('pesan', 'Berhasil import ' . count($data_final) . ' data.');
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('pesan', 'Gagal: ' . $e->getMessage());
        }
        redirect('home');
    }
}