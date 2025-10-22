<style>
    .card-img-top {
    height: 200px;
    object-fit: contain;
    background-color: #f9f9f9;
}

.card-body {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card-title {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.card-body small {
    min-height: 40px;
    display: block;
}

.card-body .badge {
    font-size: 1rem;
    padding: 10px;
}
</style>

<div class="container-fluid">
    <!-- Carousel -->
    <div id="carouselExampleIndicators" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= base_url('assets/img/slider1.jpg') ?>" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?= base_url('assets/img/slider2.jpg') ?>" class="d-block w-100" alt="...">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Produk Cards -->
    <div class="row text-center">
        <?php foreach ($peralatan_olahraga as $brg) : ?>
            <div class="col-md-3 mb-4 d-flex">
                <div class="card shadow-sm w-100 d-flex flex-column">
                    <img src="<?= base_url('/upload/' . $brg->gambar) ?>" class="card-img-top" alt="<?= $brg->nama_barang ?>">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title"><?= $brg->nama_barang ?></h5>
                            <small class="text-muted"><?= $brg->keterangan ?></small><br>
                            <span class="badge bg-warning">
                                Rp. <?= number_format($brg->harga, 0, ',', '.') ?>
                            </span>
                        </div>
                        <div>
                            <a href="<?= base_url('dashboard/tambah_ke_keranjang/' . $brg->id) ?>" class="btn btn-sm btn-primary w-100 mt-3">
                                Tambah ke Keranjang
                            </a>
                        </div>
                        <div>
                            <a href="<?= base_url('dashboard/detail/' . $brg->id) ?>" class="btn btn-sm btn-success w-100 mt-3">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>