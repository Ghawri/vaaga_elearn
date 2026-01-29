<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','History list'.' | '.app_name()); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
   <div class="card-header">
      <h3 class="page-title float-left mb-0">History list</h3>
   </div>
   <div class="card-body">
      <div class="table-responsive">
         <table id="myTable" class="table table-bordered table-striped dt-select ">
            <thead>
               <tr>
                  <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                  <th>Student Name</th>
                  <th>Course</th>
                  <th>Status</th>
                  <th>Tutor</th>
                  <th>Scheduled Date</th>
                  <th>Action</th>
               </tr>
            </thead>
            <tbody>
               <?php $count=0; ?>
               <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

               <?php $count++; ?>
               <tr data-entry-id="1" role="row" class="odd">
                  <td><?=$count?></td>
                  <td><?php echo e($demo->demo_request->name); ?></td>
                  <td><?php echo e($demo->course->title); ?></td>
                  <td><?php echo e($demo->demo_request->demo_status); ?></td>
                  <td><?php echo e($demo->teacher->first_name); ?> <?php echo e($demo->teacher->last_name); ?></td>
                  <td><?php echo e($demo->date_time); ?></td>
                  <td>

                     <?php if($demo->internal_id): ?>
                     <a href="https://asia-eu-2.meeting-recordings.com/playback/presentation/2.3/<?php echo e($demo->internal_id); ?>" target="_blank">Watch</a>
                     <?php endif; ?>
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