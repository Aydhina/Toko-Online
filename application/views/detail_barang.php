<div class="container-fluid">
    <div class="card">
        <h5 class="card-header">Detail Produk</h5>
        <div class="card-body">

            <?php foreach($barang as $brg) : ?>
            <div class="row">
                <div class="col-md-4">
                    <img src="<?php echo base_url(). '/upload/'.$brg->gambar ?>" class="card-img-top">
                </div>
                <div class="col-md-8">
                    <table class="table">
                        <tr>
                            <td>Nama Produk</td>
                            <td><strong><?php echo $brg->nama_barang; ?>
                            </strong></td>
                        </tr>

                        <tr>
                            <td>Keterangan</td>
                            <td><strong><?php echo $brg->keterangan; ?>
                            </strong></td>
                        </tr>

                        <tr>
                            <td>Kategori</td>
                            <td><strong><?php echo $brg->kategori; ?>
                            </strong></td>
                        </tr>

                        <tr>
                            <td>Stok</td>
                            <td><strong><?php echo $brg->stok; ?>
                            </strong></td>
                        </tr>

                        <tr>
                            <td>Harga</td>
                            <td>
                                <strong>
                                    <div class="btn btn-sm btn-success">
                                        Rp <?= number_format($brg->harga, 0, ',', '.'); ?>
                                    </div>
                                </strong>
                            </td>
                        </tr>
                    </table>

                    <div>
                        <a href="<?= base_url('dashboard/tambah_ke_keranjang/' . $brg->id) ?>" class="btn btn-sm btn-primary w-100 mt-3">
                            Tambah ke Keranjang
                        </a>
                    </div>

                    <div>
                        <a href="<?= base_url('dashboard/index/') ?>" class="btn btn-sm btn-danger w-100 mt-3">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            <?php endforeach; ?>
        </div>
    </div>
</div>