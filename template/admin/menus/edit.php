<?php


require_once(BASE_PATH . '/template/admin/layouts/header.php');


?>

    <section class="pt-3 pb-1 mb-2 border-bottom">
        <h1 class="h5">Edit Menu</h1>
    </section>

    <section class="row my-3">
        <section class="col-12">
            <form method="post" action="<?= url('admin/menu/update/' . $menu['id']) ?>">

                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter name ..."
                           value="<?= $menu['name'] ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="url">url</label>
                    <input type="text" class="form-control" id="url" name="url" placeholder="Enter url ..."
                           value="<?= $menu['url'] ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="parent_id">parent ID</label>
                    <select name="parent_id" id="parent_id" class="form-control" autofocus>
                        <option value="" <?= empty($menu['parent_id']) ? 'selected' : '' ?>>root</option>
                        <?php foreach ($menus as $selectMenu) { ?>
                            <?php if ($selectMenu['id'] != $menu['id']) { ?>
                                <option value="<?= $selectMenu['id'] ?>" <?= $menu['parent_id'] == $selectMenu['id'] ? 'selected' : '' ?>>
                                    <?= $selectMenu['name'] ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-sm">update</button>
            </form>
        </section>
    </section>

<?php


require_once(BASE_PATH . '/template/admin/layouts/scripts.php');


?>