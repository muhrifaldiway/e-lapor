<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="<?= base_url('menu/updatemenu') ?>" method="POST">
                        <?php foreach ($menu as $_menu) : ?>
                            <input type="hidden" name="id" value="<?= $_menu['id']; ?>">
                            <div class="form-group">
                                <input type="text" class="form-control" id="menu" name="menu" placeholder="Menu name" value="<?= $_menu['menu']; ?>">
                            </div>
                        <?php endforeach; ?>
                        <button type="submit" class="btn btn-primary">Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->