<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Invoice Details</h3>
                        <div class="box-tools pull-right">
                            <button onclick="window.print()" class="btn btn-primary btn-sm">
                                <i class="fa fa-print"></i> Print
                            </button>
                            <a href="<?php echo base_url('admin/pathology'); ?>" class="btn btn-default btn-sm">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                    <div class="box-body">
                        <?php 
                        // Display your bill details here
                        echo $bill_details; 
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>