<?php $request = app('Illuminate\Http\Request'); ?>


<?php $__env->startSection('title', __('labels.backend.blogs.title').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Blog Categories</h3>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('blog_create')): ?>
                <div class="float-right">
                    <a href="<?php echo e(route('admin.blogs-cat.add')); ?>" class="btn btn-success">Add Category</a>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-body">

            <div class="table-responsive">

                <table id="myTable"
                       class="table table-bordered table-striped">
                    <thead>
                    <tr>
                       <th>S.No.</th>
                       <th>Name</th>
                       <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($k+1); ?></td>
                            <td><?php echo e($cat->name); ?></td>
                            <td>
                                <a href="<?php echo e(route('admin.blogs-cat.edit',['id'=>$cat->id])); ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?del=<?php echo e($cat->id); ?>" onclick="return confirm('Do you want to delete?')" class="btn btn-sm btn-danger">Delete</a>
                                
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        
                    </tbody>
                </table>

            </div>

        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>

        $(document).ready(function () {
          

            $('#myTable').DataTable();
});
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>