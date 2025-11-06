<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <?php foreach ($users as $_users) : ?>
                <form action="<?= base_url('admin/edituser/') . $_users['id']; ?>" method="POST">
                    <input type="hidden" name="id" value="<?= $_users['id']; ?>">
                    <div class="form-group row">
                        <label for="email" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="email" name="email" value="<?= $_users['email']; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="fullname" class="col-sm-2 col-form-label">Full Name</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="fullname" name="name" value="<?= $_users['name']; ?>" readonly>
                            <?= form_error('name', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch col-sm-10 offset-2">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?php if ($_users['is_active'] == 1) : ?> checked <?php endif; ?>>
                            <label class="custom-control-label" for="is_active">Active ?</label>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="form-group row">
                    <div class="col-sm-10 offset-2">
                        <a href="<?= base_url('admin/usermanagement'); ?>" class="btn btn-danger">Back</a>
                        <button type="submit" class="btn btn-primary">Edit</button>
                    </div>
                </div>
                </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->