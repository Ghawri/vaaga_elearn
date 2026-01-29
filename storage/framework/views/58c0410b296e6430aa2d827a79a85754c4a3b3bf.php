<?php
use App\Models\Batch;
?>
<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Batch Fees'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

 
    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">Tutor Fees for <?php echo e($batch->name); ?></h3>

            <div class="float-right">
                <a href="/user/batches" class="btn btn-sm btn-primary">Batch List</a>
            </div>
          
        </div>
        <div class="card-body">
            <?php if($tb): ?>
            <form method="POST">
                <?php echo csrf_field(); ?>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="fees">Per Hour Fees*</label>
                  <input type="number" required name="fees" value="<?php if($tb): ?><?php echo e($tb->fees); ?><?php endif; ?>" id="fees" class="form-control" min="0">
                </div>
               <div class="col-md-3 mb-3">
                     <label for="fees_schedule">Total Hours*</label>
                  <input type="number" required name="fees_schedule" value="<?php if($tb): ?><?php echo e($tb->fees_schedule); ?><?php endif; ?>" id="fees_schedule" class="form-control" min="1">

                </div> 
                <div class="col-md-3 mb-3">
                    <input type="hidden" name="tb_id" value="<?php echo e($tb->id); ?>">
                    <br>
                    <input type="submit" name="submit" class="btn  btn-primary" value="Update Fees">
                </div>

             <!--    <div class="col-12">
                    <p>
                        Min Completion(%) for Payment must be Factor of 100.
                    </p>
                </div> -->
                
            </div>
</form>

<?php else: ?>


<center>
    <h4>Kindly Assign Tutor to update fees</h4>
</center>

<?php endif; ?>




        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>


    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>