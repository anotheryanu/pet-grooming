<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Pelanggan</h1>
        <a href="<?= site_url('customer/create') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Pelanggan
        </a>
    </div>

    <!-- Search Bar -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Cari Pelanggan</h6>
        </div>
        <div class="card-body">
            <form method="get" action="<?= site_url('customer') ?>">
                <div class="input-group">
                    <input type="text" class="form-control" name="keyword" placeholder="Cari berdasarkan nama atau telepon..." value="<?= $keyword ?? '' ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <?php if ($keyword): ?>
                            <a href="<?= site_url('customer') ?>" class="btn btn-secondary">
                                <i class="fas fa-sync"></i> Reset
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pelanggan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>No Telepon</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($customers)): ?>
                            <?php $no = 1 + (($pager->getCurrentPage() - 1) * 10); ?>
                            <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="text-center">
                                        <?php if ($customer['foto'] && file_exists('uploads/customers/' . $customer['foto'])): ?>
                                            <img src="<?= base_url('uploads/customers/' . $customer['foto']) ?>" 
                                                 alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                        <?php else: ?>
                                            <div style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-user fa-2x text-secondary"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $customer['nama'] ?></td>
                                    <td><?= $customer['no_telp'] ?></td>
                                    <td><?= substr($customer['alamat'], 0, 50) . (strlen($customer['alamat']) > 50 ? '...' : '') ?></td>
                                    <td><?= date('d/m/Y', strtotime($customer['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= site_url('customer/show/' . $customer['id']) ?>" class="btn btn-info btn-sm" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= site_url('customer/edit/' . $customer['id']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $customer['id'] ?>, '<?= $customer['nama'] ?>')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data pelanggan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($pager): ?>
                <?= $pager->links('default', 'bootstrap_pagination') ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id, nama) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Apakah Anda yakin ingin menghapus pelanggan " + nama + "?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= site_url('customer/delete/') ?>' + id;
            }
        })
    }
</script>

<?= $this->endSection(); ?>