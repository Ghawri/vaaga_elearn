<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Batch list'.' | '.app_name()); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
   <div class="card-header">
      <h3 class="page-title float-left mb-0">Batch list</h3>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('course_create')): ?>
      <div class="float-right">
         <a href="<?php echo e(route('admin.batch.create')); ?>"
            class="btn btn-success"><?php echo app('translator')->getFromJson('strings.backend.general.app_add_new'); ?></a>
      </div>
      <?php endif; ?>
   </div>
   <div class="card-body">
      <div class="table-responsive">
         <table id="myTable" class="table table-bordered table-striped dt-select ">
            <thead>
               <tr>
                  <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                  <th>Batch Name</th>
                  <th>Course Name</th>
                  <th>Batch Duration</th>
                  <th>Batch class time</th>
                  <th>Batch Repeat</th>
                  <th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
               </tr>
            </thead>
            <tbody>
               <?php $count=0; ?>
               <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <?php if($l->batches->name): ?>
               <?php $count++; ?>
               <tr data-entry-id="1" role="row" class="odd">
                  <td><?=$count?></td>
                  <td><?php echo e($l->batches->name); ?></td>
                  <td><?php echo e($l->course->title); ?></td>
                  <td><?php echo e($l->batches->start_date); ?> - <?php echo e($l->batches->end_date); ?></td>
                  <td><?php echo e($l->batches->start_time); ?> - <?php echo e($l->batches->end_time); ?></td>
                  <td>
                     <?php
                        $days=array("Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday");
                        $wdays=json_decode($l->batches->occur,true);
                        foreach($wdays as $wd){
                         echo $days[$wd].", ";
                        
                        }
                        
                        ?>
                  </td>
                  <td>
                     <?php if($l->active=='1'): ?>
                     <a href="<?php echo route('admin.batch.batchassign', ['id' => $l->batches->id]); ?>" class="btn btn-xs btn-primary mb-1"><i class="icon-plus"></i></a>
                     <a href="<?php echo route('admin.batch.edit', ['id' => $l->batches->id]); ?>" class="btn btn-xs btn-info mb-1"><i class="icon-pencil"></i></a>
                     <a href="<?php echo route('admin.batch.delete', ['id' => $l->batches->id]); ?>" onclick="return confirm('Do you really want to delete this batch')" class="btn btn-xs btn-danger mb-1"><i class="fa fa-trash"></i></a>
                     <!-- <a href="javascript:void(0)" data-batch="<?php echo e($l->id); ?>"    class="btn btn-xs btn-warning mb-1 notify"><i class="icon-bell"></i></a> -->

                     <a class="btn btn-info btn-sm" href="/user/batch/batch-progress-list/<?php echo e($l->batches->id); ?>">Progress</a>
                     <?php else: ?>
                     <p>This batch no longer belongs to you.</p>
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