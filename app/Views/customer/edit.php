<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Pelanggan</h1>
        <a href="<?= site_url('customer') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <!-- Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Pelanggan</h6>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('customer/update/' . $customer['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <form action="<?= site_url('customer/update/' . $customer['id']) ?>"
                    method="post"
                    enctype="multipart/form-data">

                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?= old('nama', $customer['nama']) ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_telp">Nomor Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="no_telp" name="no_telp" value="<?= old('no_telp', $customer['no_telp']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= old('alamat', $customer['alamat']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto Saat Ini</label><br>
                        <?php if ($customer['foto'] && file_exists('uploads/customers/' . $customer['foto'])): ?>
                            <img src="<?= base_url('uploads/customers/' . $customer['foto']) ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                            <input type="hidden" name="old_foto" value="<?= $customer['foto'] ?>">
                        <?php else: ?>
                            <div style="width: 100px; height: 100px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user fa-3x text-secondary"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="foto">Ganti Foto (Opsional)</label>
                        <input type="file" class="form-control-file" id="foto" name="foto" accept="image/*">
                        <small class="form-text text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="<?= site_url('customer') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>