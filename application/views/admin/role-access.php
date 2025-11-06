<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
        <div class="col-lg-6">
            <?= $this->session->flashdata('message'); ?>
            <h5>Role : <?= $role['role'] ?></h5>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Menu</th>
                        <th scope="col">Access</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($menu as $_menu) : ?>
                        <tr>
                            <th scope="row"><?= $i; ?></th>
                            <td><?= $_menu['menu']; ?></td>
                            <td>
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input changed" id="changed_<?= $i; ?>" <?= check_access($role['id'], $_menu['id']); ?> data-role="<?= $role['id']; ?>" data-menu="<?= $_menu['id']; ?>">
                                    <label class="custom-control-label" for="changed_<?= $i; ?>"></label>
                                </div>
                            </td>
                        </tr>
                        <?php $i++; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="<?= base_url('admin/role'); ?>" class="btn btn-primary">Back</a>
        </div>
    </div>

</div>
<!-- /.container-fluid -->