<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Student list'.' | '.app_name()); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
   <div class="card-header">
      <h3 class="page-title float-left mb-0">Student list</h3>
   </div>
   <div class="card-body">
      <div class="table-responsive">
         <table id="myTable" class="table table-bordered table-striped dt-select ">
            <thead>
               <tr>
                  <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                  <th>Student Name</th>
                  <th>Batch</th>
               </tr>
            </thead>
            <tbody>
               <?php $count=0; ?>
               <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <?php if($l->student): ?>

               <?php $count++; ?>
               <tr data-entry-id="1" role="row" class="odd">
                  <td><?=$count?></td>
                  <td><?php echo e($l->student->first_name); ?> <?php echo e($l->student->last_name); ?></td>
                  <td><?php echo e($l->batches->name); ?></td>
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