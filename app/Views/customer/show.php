<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pelanggan</h1>
        <div>
            <a href="<?= site_url('customer/edit/' . $customer['id']) ?>" class="btn btn-sm btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="<?= site_url('customer') ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Foto -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Foto</h6>
                </div>
                <div class="card-body text-center">
                    <?php if ($customer['foto'] && file_exists('uploads/customers/' . $customer['foto'])): ?>
                        <img src="<?= base_url('uploads/customers/' . $customer['foto']) ?>" style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%;">
                    <?php else: ?>
                        <div style="width: 200px; height: 200px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-user fa-5x text-secondary"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Info Pelanggan -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pelanggan</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Lengkap</th>
                            <td><?= $customer['nama'] ?></td>
                        </tr>
                        <tr>
                            <th>Nomor Telepon</th>
                            <td><?= $customer['no_telp'] ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><?= nl2br($customer['alamat']) ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal Daftar</th>
                            <td><?= date('d F Y H:i:s', strtotime($customer['created_at'])) ?></td>
                        </tr>
                        <tr>
                            <th>Terakhir Update</th>
                            <td><?= date('d F Y H:i:s', strtotime($customer['updated_at'])) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Hewan Peliharaan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Hewan Peliharaan</h6>
        </div>
        <div class="card-body">
            <?php if (!empty($pets)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Hewan</th>
                                <th>Jenis</th>
                                <th>Umur</th>
                                <th>Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($pets as $pet): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $pet['nama_pet'] ?></td>
                                    <td><?= $pet['jenis'] ?></td>
                                    <td><?= $pet['umur'] ?> tahun</td>
                                    <td>
                                        <?php if ($pet['foto'] && file_exists('uploads/pets/' . $pet['foto'])): ?>
                                            <img src="<?= base_url('uploads/pets/' . $pet['foto']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                        <?php else: ?>
                                            <i class="fas fa-paw fa-2x text-secondary"></i>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">Belum ada hewan peliharaan terdaftar</div>
            <?php endif; ?>
            <a href="<?= site_url('pet/create/' . $customer['id']) ?>" class="btn btn-sm btn-success">
                <i class="fas fa-plus"></i> Tambah Hewan
            </a>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>