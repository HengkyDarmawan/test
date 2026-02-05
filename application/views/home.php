<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Laporan Penjualan</h1>
    <button class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#importModal">
        <i class="fas fa-file-import fa-sm text-white-50"></i> Import & Gabung Data
    </button>
</div>

<?php if($this->session->flashdata('pesan')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Sukses!</strong> <?= $this->session->flashdata('pesan'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Hasil Import (Auto-Merge Duplikat)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Total Pembeli</th>
                        <th>Total Produk</th>
                        <th>Total Penjualan</th>
                        <th>Konversi (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data_import as $row): ?>
                    <tr>
                        <td><?= $row->kode_produk; ?></td>
                        <td><?= $row->nama_produk; ?></td>
                        <td><?= number_format($row->total_pembeli_siap, 0, ',', '.'); ?></td>
                        <td><?= number_format($row->total_produk_siap, 0, ',', '.'); ?></td>
                        <td>Rp <?= number_format($row->total_penjualan_siap, 0, ',', '.'); ?></td>
                        <td><?= $row->tingkat_konversi_siap; ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="importModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload File Excel</h5>
                <button class="close" type="button" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="<?= base_url('home/proses_upload') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pilih File (.xlsx / .xls)</label>
                        <input type="file" name="excel_file" class="form-control-file" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit">Proses Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>