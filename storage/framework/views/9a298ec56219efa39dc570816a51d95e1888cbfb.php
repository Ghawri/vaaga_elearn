<?php
use App\Models\Batch;
?>
<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Class list'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

 
    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">My Classes</h3>
          
        </div>
        <div class="card-body">
            <div class="table-responsive">
        
                <table id="myTable" class="table table-bordered table-striped dt-select ">
                    <thead>
                    <tr>

                     <th style="text-align:center;"><input type="checkbox" class="mass" id="select-all"/>
                                </th>

                        <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>

                        <th>Batch Name</th>
                        <th>Course Name</th>
                        <th>Batch Fees</th>
                        <th>Completion</th>
                        <th>Batch Duration</th>
                        <th>Batch class time</th>                        
                        <th>Batch Repeat</th>
                      
                            <th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
                       
                    </tr>
                    </thead>

                   <tbody>
                       <?php $count=0; ?>
                          <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                       
                       <?php $count++; ?>
   <tr data-entry-id="1" role="row" class="odd">
      <td class="text-center">
        <input type="checkbox" class="single" name="id[]" value="1">
      </td>
      
      <td><?=$count?></td>
      <td><?php echo e($l->name); ?></td>   
     
      <td><?php echo e($l->course->title); ?></td>
        <td><?php echo e($l->fees); ?></td>  
      <td>
          <?php
          $lo = new Batch;
          $ar = $lo->bacthCompletion($l->id,Auth::user()->id);
           ?>

           <?php echo e($ar['completed']); ?>/<?php echo e($ar['total']); ?>

           <?php if($ar['total']!=0): ?>
            (<?php echo e(floor($ar['completed']*100/$ar['total'])); ?>%)
           <?php endif; ?>
      </td>
      <td><?php echo e($l->start_date); ?> - <?php echo e($l->end_date); ?></td>
      <td><?php echo e($l->start_time); ?> - <?php echo e($l->end_time); ?></td>
      <td>
        <?php
         $days=array("Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday");
         $wdays=json_decode($l->occur,true);
         foreach($wdays as $wd){
          echo $days[$wd].", ";

         }

         ?>
      </td>
      <td>
        <?php if($l->active=='1'): ?>
         <a href="<?php echo route('admin.myclass.details', ['id' => $l->id]); ?>" class="btn btn-xs btn-primary mb-1"><i class="icon-eye"></i></a>

         <a href="<?php echo route('admin.myclass.upload', ['id' => $l->id]); ?>" class="btn btn-xs btn-info mb-1"><i class="icon-cloud-upload"></i></a>

       <a href="<?php echo route('admin.myclass.attendance', ['id' => $l->id]); ?>" class="btn btn-xs btn-info mb-1"><i class="fa fa-users" aria-hidden="true"></i>

        <a href="<?php echo e(route('admin.myclass.assignment',['id'=>$l->id])); ?>" class="btn btn-outline-info mb-1">Assignment</a>
        <a href="<?php echo e(route('admin.myclass.exam',['id'=>$l->id])); ?>" class="btn btn-outline-info mb-1">Subjective Exam</a>

        <a href="/user/batch-progress-list-teacher/<?php echo e($l->id); ?>" class="btn btn-outline-info mb-1">Progress</a>
</a>

<?php else: ?>

<p>This batch no longer belongs to you.</p>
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