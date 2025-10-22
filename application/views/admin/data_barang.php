<style>
.btn-close {
    background: none;
    border: none;
    opacity: 1;
    position: relative;
    width: 1em;
    height: 1em;
}

.btn-close::before {
    content: "×";
    font-size: 1.5rem;
    position: absolute;
    top: 0;
    left: 0;
    color: black;
}
</style>

<div class="container-fluid">
    <button class="btn btn-sm btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambah_barang">
        <i class="fas fa-plus fa-sm"></i> Tambah Barang
    </button>

    <table class="table table-bordered table-striped">
        <thead class="table-primary text-center">
            <tr>
                <th>NO</th>
                <th>NAMA BARANG</th>
                <th>KETERANGAN</th>
                <th>KATEGORI</th>
                <th>HARGA</th>
                <th>STOK</th>
                <th colspan="3">AKSI</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            foreach ($barang as $brg) : ?>
                <tr class="align-middle">
                    <td><?= $no++ ?></td>
                    <td><?= $brg->nama_barang ?></td>
                    <td><?= $brg->keterangan ?></td>
                    <td><?= $brg->kategori ?></td>
                    <td>Rp <?= number_format($brg->harga, 0, ',', '.') ?></td>
                    <td><?= $brg->stok ?></td>
                    <td><div class="btn btn-success btn-sm"><i class="fas fa-eye"></i></div></td>
                    <td>
                    <?php echo anchor(
                        'admin/data_barang/hapus/' . $brg->id,
                        '<div class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin hapus barang ini?\')">
                            <i class="fas fa-trash"></i>
                        </div>'
                    ); ?>
                    </td>
                    <td><?php echo anchor('admin/data_barang/edit/' .$brg->id, '<div class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></div>') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="tambah_barang" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">FORM INPUT PRODUK</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="<?php echo base_url(). 'admin/data_barang/tambah_aksi'?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama barang</label>
                <input type="text" name="nama_barang" class="form-control">
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <input type="text" name="keterangan" class="form-control">
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select class="form-control" name="kategori">
                    <option>Elektronik</option>
                    <option>Pakaian Pria</option>
                    <option>Pakaian Wanita</option>
                    <option>Pakaian Anak-Anak</option>
                    <option>Peralatan Olahraga</option>
                </select>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="text" name="harga" class="form-control">
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="text" name="stok" class="form-control">
            </div>

            <div class="form-group">
                <label>Gambar Produk</label><br>
                <input type="file" name="gambar" class="form-control">
            </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
