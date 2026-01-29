<?php $__env->startSection('content'); ?>

<div class="card">
    <div class="card-header">

        <h3 class="page-title d-inline">Home Video</h3>
        <div class="container">
            <div class="row pt-5">
                <label for="">Home Video Link</label>
                <form action="<?php echo e(route('admin.updateLink')); ?>" method="POST" class="w-100">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="id" value="<?php echo e($link->id); ?>">
                    <textarea name="link" id="" cols="" rows="3" class="w-100"> <?php echo e($link->link); ?></textarea>
                    
                    <button type="submit" class="btn btn-primary mt-3 mx-atuo">Update</button>
                </form>
            </div>
        </div>
    </div>

    <?php $__env->stopSection(); ?>

    <?php $__env->startPush('after-scripts'); ?>
    <script type="text/javascript">
        $('#myTable').DataTable();

        $("#select2insidemodal").select2({
            dropdownParent: $("#exampleModal")
        });
    </script>
    <?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>