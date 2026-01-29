<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Reorded Class'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

 
    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0"><?php echo e($batch->name); ?> Recordings</h3>
          
        </div>
        <div class="card-body">
          <div class="row">
             <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-3" style="margin-bottom: 10px;">
              <div style="height: 100%;
    width: 100%;
    border: 1px solid #2f353a54;
    padding: 12px 0px;
    border-radius: 7px;
    margin: 0px 10px;">
              <a href="https://asia-eu-2.meeting-recordings.com/playback/presentation/2.3/<?php echo e($rec->internal_id); ?>" target="_blank" style="    color: #0e0e0e;">
              <h1 style="    font-size: 16px;
    text-align: center;"><?php if($rec->lesson): ?> <?php echo e($rec->lesson->title); ?> <?php endif; ?></h1>
              <p style="font-size: 10px;
    text-align: center;"><?php echo e(date("d M Y",strtotime($rec->created_at))); ?></p>
            </a>
          </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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