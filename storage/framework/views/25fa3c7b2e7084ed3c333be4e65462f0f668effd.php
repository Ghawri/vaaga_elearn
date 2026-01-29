<?php
use App\Models\Course;

?>
<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Course list'.' | '.app_name()); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
   <div class="card-header">
      <h3 class="page-title float-left mb-0">Assigned Subject list</h3>
   </div>
   <div class="card-body">
      <div class="table-responsive">
         <table id="myTable" class="table table-bordered table-striped dt-select ">
            <thead>
               <tr>
                  <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                  <th>Subject Name</th>
                  <!-- <th>Category</th> -->
               </tr>
            </thead>
            <tbody>
               <?php $count=0; ?>
               <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

               <?php $count++; ?>
               <tr data-entry-id="1" role="row" class="odd">
                  <td><?=$count?></td>
                  <td>
                     
                     <?php 

                     $cro = new Course();
                     echo $cro->getCouseNameWithCat($c->id);
                     ?>
                  </td>
                  <!-- <td><?php echo e($c->category->name); ?></td> -->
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