<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="<?= base_url('menu/updatesubmenu') ?>" method="POST">
                        <?php foreach ($submenu as $_submenu) : ?>
                            <input type="hidden" name="id" value="<?= $_submenu['id']; ?>">
                            <div class="form-group">
                                <input type="text" class="form-control" id="title" name="title" placeholder="Submenu title" value="<?= $_submenu['title']; ?>">
                            </div>
                            <div class="form-group">
                                <select name="menu_id" id="menu_id" class="form-control">
                                    <?php foreach ($menutitle as $_menutitle) : ?>
                                        <option value="<?= $_submenu['menu_id']; ?>"><?= $_menutitle['menu']; ?></option>
                                    <?php endforeach; ?>
                                    <?php foreach ($menu as $_menu) : ?>
                                        <option value="<?= $_menu['id']; ?>"><?= $_menu['menu']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="url" name="url" placeholder="Submenu URL" value="<?= $_submenu['url']; ?>">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="icon" name="icon" placeholder="Submenu icon" value="<?= $_submenu['icon']; ?>">
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" <?php if ($_submenu['is_active'] == 1) : ?> checked <?php endif; ?>>
                                    <label class="custom-control-label" for="is_active">Active ?</label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->