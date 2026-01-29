<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title',' Upload Subjective Exam'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>
<style type="text/css">
  form{
    display: inline-block;
  }
</style>
 
    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0"><?php echo e($batch->name); ?> Upload Subjective Exam</h3>
          
        </div>
        <div class="card-body">
<form method="POST" action="" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
            <div class="row">
               <div class="col-md-4">
                  <label>Title</label>
                        <input type="text" name="title" required value="<?php echo e(old('title')); ?>" class="form-control">   
               </div>

               <div class="col-md-4">
                  <label>Exam Date</label>
                        <input type="date" name="date" min="<?php echo e(date('Y-m-d')); ?>" required value="<?php echo e(old('date')); ?>" class="form-control">   
               </div>


               <div class="col-md-4">
                  
                   <label>Select the file to upload.</label>
                  <input class="form-control" accept="application/msword,application/pdf, image/*" required name="file" type="file">            
               </div>
               <div class="col-md-4">
                  <input name="batch_id" type="hidden" value="<?php echo e($batch->id); ?>">
                  <input class="btn btn-primary" style="margin-top: 18px;" type="submit" value="Upload File">            
               </div>
            </div>
        </form>
          

<br>

<hr>
          <div class="table-responsive">
        
                <table id="myTable" class="table table-bordered table-striped dt-select ">
                    <thead>
                    <tr>
                        <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                        <th>Title</th>
                        <th>Exam Date</th>
                        <th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
                       
                    </tr>
                    </thead>

                   <tbody>
                    <?php
                    $sl = 1;
                    ?>
                    <?php $__currentLoopData = $assignment_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($sl++); ?></td>
                        <td><?php echo e($assignment->title); ?></td>
                        <td><?php echo e(date("d M Y",strtotime($assignment->exam_date))); ?></td>
                        <td>
                              <a href="<?php echo e(asset($assignment->file)); ?>" download="" class="btn btn-xs btn-primary mb-1"><i class="fa fa-download" aria-hidden="true"></i></a>
                              <a href="/user/myclass/exam/<?php echo e($assignment->id); ?>/uploads"  class="btn btn-xs btn-info mb-1"><i class="fa fa-users" aria-hidden="true"></i></a>

                              <a href="/user/myclass/exam/<?php echo e($assignment->id); ?>/delete" onclick="return confirm('Do you want to delete?')" class="btn btn-xs btn-danger mb-1"><i class="icon-trash"></i></a>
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
$('#myTable').DataTable();

    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>