<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Subjective Exam Uploads'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>
<style type="text/css">
  form{
    display: inline-block;
  }
</style>
 
    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0"><?php echo e($batch->name); ?> Uploaded Subjective Exam</h3>
          
        </div>
        <div class="card-body">

          
          <div class="table-responsive">
        
                <table id="myTable" class="table table-bordered table-striped dt-select ">
                    <thead>
                    <tr>
                        <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                        <th>Student</th>
                        <th>Status</th>
                        <th>Uploaded File</th>
                        <th>Action</th>
                       
                    </tr>
                    </thead>

                   <tbody>
                    <?php
                    $sl = 1;
                    ?>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($user->user): ?>
                    <tr>
                        <td><?php echo e($sl++); ?></td>
                        <td><?php echo e($user->user->first_name); ?> <?php echo e($user->user->last_name); ?></td>
                        <td>
                            <?php if($user->uploaded): ?>
                                <span class="badge badge-success">Uploaded</span>
                            <?php else: ?>
<span class="badge badge-danger">Not Uploaded</span>
                            <?php endif; ?>
                        </td>
                        <td> 
                            <?php if($user->uploaded): ?>
                            
                            <a href="<?php echo e(asset($user->assignment->file)); ?>" download="" class="btn btn-xs btn-primary mb-1"><i class="fa fa-download" aria-hidden="true"></i></a>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if($user->uploaded): ?>
                                <?php if($user->assignment->marks): ?>

                               Marks:  <?php echo e($user->assignment->marks); ?>


                                <?php else: ?>

                                <form method="post">
                                    <?php echo csrf_field(); ?>

                                    <input type="text" name="marks" class="form-control mb-2" placeholder="Enter Marks">
                                    <input type="hidden" name="upload_id" value="<?php echo e($user->assignment->id); ?>">
                                    <input type="submit" name="submit" value="Submit" class="btn btn-sm btn-primary">
                                    
                                </form>

                                <?php endif; ?>

                                  <?php endif; ?>


                        </td>
                    </tr>
                    <?php endif; ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      
                    </tbody>
                </table>
            </div>

        
           
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>
$('#myTable').DataTable();

    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>