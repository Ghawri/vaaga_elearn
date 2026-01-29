<?php $__env->startSection('title'); ?>
    BtoB Clients - <?php echo e(env('APP_NAME')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">BtoB Clients</h3>
            <div class="float-right">
                <a href="<?php echo e(route('admin.btob.create')); ?>" class="btn btn-success">Add new</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Sr No</th>
                            <th>Organization Name</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Code</th>
                            <th>Action &nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $count=0; ?>
                        <?php $__currentLoopData = $btob_lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $btob): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $count++ ?>
                            <tr>
                                <td><?php echo e($count); ?></td>
                                <td>
                                    <?php echo e($btob->org_name); ?>

                                </td>
                                <td>
                                    <?php echo e($btob->first_name); ?>

                                </td>
                                <td><?php echo e($btob->email); ?></td>
                                <td><?php echo e($btob->coupon_code); ?></td>
                                <td>
                                    <a href="<?php echo e(route('admin.btob.edit', ['id' => $btob->id])); ?>"
                                        class="btn btn-xs btn-info mb-1"><i class="icon-pencil"></i></a>

                                    <a href="?del=<?php echo e($btob->id); ?>" onclick="return confirm('DO you want to delete?')"
                                        title="Delete <?php echo e($btob->first_name); ?>" class="btn btn-xs btn-danger text-white mb-1"
                                        style="cursor:pointer;"> <i class="fa fa-trash"></i> </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>


            <div class="d-flex justify-content-end">
                <?php echo e($btob_lists->links()); ?>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>