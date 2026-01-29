<?php $__env->startSection('title', __('Batch Progress').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>
<style type="text/css">
    .bd-bg-info{
            border: 1px solid #17a2b8;
    background-color: #17a2b8;
    color: #fff;
    padding: 1px 6px;
    border-radius: 5px;
    }
    .bd-bg-secondary{
            border: 1px solid #6c757d;
    background-color: #6c757d;
    color: #fff;
    padding: 1px 6px;
    border-radius: 5px;
    }
    .bd-bg-Success{
            border: 1px solid #198754;
    background-color: #198754;
    color: #fff;
    padding: 1px 6px;
    border-radius: 5px;
    }
    .f-12{
        font-size: 12px !important;
    }
</style>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Batch Progress</h3>
            

        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <ul class="list-unstyled">
                       <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="pb-3">
                          <h6 class="pb-2"><?php echo e($lesson->title); ?></h6> 

                          <?php $__currentLoopData = $lesson->lesson_lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ll): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php $__currentLoopData = $lession_complete_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lession_complete): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($ll->id == $lession_complete->lession_id): ?>

                              <?php if($lession_complete->status == 'completed'): ?>
                                <p class="px-3"><?php echo e($ll->title); ?> <span class="mx-5 bd-bg-Success f-12">Completed</span></p>
                              <?php elseif($lession_complete->status == 'ongoing'): ?>
                                <p class="px-3"><?php echo e($ll->title); ?> <span class="mx-5 bd-bg-info f-12">Ongoing</span></p>
                              <?php else: ?>
                                <p class="px-3"><?php echo e($ll->title); ?> <span class="mx-5 bd-bg-secondary f-12">Not Started</span></p>
                              <?php endif; ?>
                            
                            <?php endif; ?>
                            
                            
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </li>
                         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </ul>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
   
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>