<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Attendance list'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

 
    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0">Attendance for <?php echo e($batch->name); ?></h3>
          
        </div>
        <div class="card-body">
  <form>
        
<div class="row">
          <div class="col-md-4">
           
        <input type="hidden" name="bid" value="<?php echo e($batch->id); ?>">
        <input type="date" name="date" class="form-control" required="">
        </div>
<div class="col-md-4">
       <button type="submit" class="btn btn-xs btn-primary mb-1" > Check Attendance</button>
      
      </div>
    </div>
  </form> 
  <hr>
            <div class="table-responsive">
        
                <table id="myTable" class="table table-bordered table-striped dt-select ">
                    <thead>
                    <tr>

                   

                        <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>

                        <th>Student Name</th>
                        <th>Date</th>
                        <th>Join Time</th>
                        <th>Status</th>
                        
                       
                    </tr>
                    </thead>

                   <tbody>
                       <?php $count=0; ?>
                       <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                       <tr>
                         <td>
                           <?php $count++;echo $count; ?>
                         </td>
                         <td><?php echo e($st->first_name); ?> <?php echo e($st->last_name); ?></td>
                         <td><?php echo e($st['date']); ?></td>
                         <td><?php echo e($st['time']); ?></td>
                         <td>
                           <?php if($st["present"]){
                            echo "Present";

                           }else{
                            echo "Absent";
                           } ?>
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