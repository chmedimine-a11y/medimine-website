<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#pending" data-toggle="tab">No Description (Bulk Add)</a></li>
                        <li><a href="#completed" data-toggle="tab">Has Description (Edit)</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="pending">
                            <form action="<?php echo site_url('admin/itemstock/custom_items_list') ?>" method="post">
                                <input type="hidden" name="action" value="bulk_update">
                                <div class="row mb10">
                                    <div class="col-md-8">
                                        <input type="text" name="common_description" class="form-control" placeholder="Enter description for ALL items below..." required>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-primary">Apply to All Empty</button>
                                    </div>
                                </div>
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Qty</th>
                                            <th>Amount</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($all_items as $item) { 
                                            if (empty($item['description'])) { ?>
                                            <tr>
                                                <td><?php echo $item['item_name']; ?></td>
                                                <td><?php echo $item['qty']; ?></td>
                                                <td><?php echo $item['amount']; ?></td>
                                                <td><?php echo $item['created_at']; ?></td>
                                            </tr>
                                        <?php } } ?>
                                    </tbody>
                                </table>
                            </form>
                        </div>

                        <div class="tab-pane" id="completed">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Item Name</th>
                                        <th>Description</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_items as $item) { 
                                        if (!empty($item['description'])) { ?>
                                        <tr>
                                            <td><?php echo $item['item_name']; ?></td>
                                            <td><span class="label label-info"><?php echo $item['description']; ?></span></td>
                                            <td><?php echo $item['qty']; ?></td>
                                            <td><?php echo $item['unit_price']; ?></td>
                                            <td>
                                                <button class="btn btn-default btn-xs" title="Edit Item"><i class="fa fa-pencil"></i></button>
                                            </td>
                                        </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>