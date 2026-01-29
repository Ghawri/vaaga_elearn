<?php $__env->startSection('title', __('Due Payments').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Payment Summary</h3>
            <div class="float-right mb-2">
    <select class="form-control form-select" id="studentType" name="type" style="width: 130px;display: inline-block;margin-left: 20px;">

    <option value="all" <?php if(request('type') == 'all'): ?> selected <?php endif; ?>>All</option>
    <option value="dues" <?php if(request('type') == 'dues'): ?> selected <?php endif; ?>>Dues Report</option>
    
</select>
</div>

        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
<div class="d-block">
                           
                        </div>



<div class="row">
    <div class="col-md-4 col-12">
                            <a href="#" style="text-decoration: none;">
                            <div class="card text-white bg-dark text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($ter); ?></h1>
                                    <h3>Total Earnings</h3>
                                </div>
                            </div>
                            </a>
                        </div>

                        <div class="col-md-4 col-12">
                            <a href="#" style="text-decoration: none;">
                            <div class="card text-white bg-success  text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($ter-$bal); ?></h1>
                                    <h3>Total Paid</h3>
                                </div>
                            </div>
                            </a>
                        </div>

                        <div class="col-md-4 col-12">
                            <a href="#" style="text-decoration: none;">
                            <div class="card text-white bg-danger text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($bal); ?></h1>
                                    <h3>Total Balance</h3>
                                </div>
                            </div>
                            </a>
                        </div>
</div>

                        <table id="myTable"
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>

                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                              
                                <th>Tutor Name</th>
                                <th>Total Earning</th>
                                <th>Total Paid</th>
                                <th>Balance</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                         

                            <tbody>

                                <?php $__currentLoopData = $tlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($k+1); ?></td>
                                    <td><?php echo e($t->first_name); ?> <?php echo e($t->last_name); ?></td>
                                    <td><?php echo e($t->earning); ?></td>
                                    <td><?php echo e($t->earning - $t->balance); ?></td>
                                    <td><?php echo e($t->balance); ?></td>
                                    <td>
                                        <a href="/user/teacher-payment-list/<?php echo e($t->id); ?>" target="_blank" class="btn btn-sm btn-primary">View Summary</a>
                                    </td>
                                    
                                </tr>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>

        $(document).ready(function () {

          $(document).on("change","#studentType",function(){

var type = $(this).val();

window.location.href = "?type="+type;


});
           

            $('#myTable').DataTable({
                processing: false,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: false,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: ':visible',
                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: ':visible',
                        }
                    },
                    'colvis'
                ],
                language:{
                    url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo e($locale_full_name); ?>.json",
                    buttons :{
                        colvis : '<?php echo e(trans("datatable.colvis")); ?>',
                        pdf : '<?php echo e(trans("datatable.pdf")); ?>',
                        csv : '<?php echo e(trans("datatable.csv")); ?>',
                    }
                }
            });

        });

    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>