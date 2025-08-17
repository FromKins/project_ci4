<div class="container pt-5">
    <a href="<?= base_url('barang/tambah'); ?>" class="btn btn-success sm mb-2"> + Tambah Data</a>
    <div class="card">
        <div class="card-header bg-info text-white mb-3">
            <h4 class="card-title">Data Barang</h4>
        </div>

    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr class="table-success">
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Qty</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($getBarang as $isi) { ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $isi['nama_barang']; ?></td>
                            <td><?= $isi['qty']; ?></td>
                            <td>Rp<?= number_format($isi['harga_beli']); ?></td>
                            <td>Rp<?= number_format($isi['harga_jual']); ?></td>
                            <td>
                                <a href="<?= base_url('barang/edit' . $isi['id_barang']); ?>" class="btn btn-warning">Edit</a>
                                <a href="<?= base_url('barang/hapus' . $isi['id_barang']); ?>" onclick="javascript:return confirm('Mau hapus??')" class="btn btn-danger">Hapus</a>
                            </td>
                        </tr>
                    <?php $no++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>