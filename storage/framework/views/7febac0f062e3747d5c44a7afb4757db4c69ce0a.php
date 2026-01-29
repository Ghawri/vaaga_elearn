<?php $__env->startSection('title'); ?>
<title>Course Progress | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class="border-bottom mb-6 pb-6">
              <div class="row">
                <div class="col-md-8">
                  <h3 class="mb-2"><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>!</h3>
                </div>
                <div class="col-md-4">
                  <a href="<?php echo e(route('feedback',['id'=>$batch_list->id])); ?>" class="btn btn-outline-info">Feedback</a>
                </div>
              </div>
              
              <div class="container pt-5">
               <div class="row ">
                  <div class="col-lg-12">
                     <ul class="list-unstyled">
                       <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="pb-3">
                          <span class="d-block text-mode fw-600"><?php echo e($lesson->title); ?></span> 

                          <?php $__currentLoopData = $lesson->lesson_lists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ll): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php $__currentLoopData = $lession_complete_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lession_complete): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($ll->id == $lession_complete->lession_id): ?>

                              <?php if($lession_complete->status == 'completed'): ?>
                                <p class="px-5"><?php echo e($ll->title); ?> <span class="badge text-bg-success mx-5">Completed</span></p>
                              <?php elseif($lession_complete->status == 'ongoing'): ?>
                                <p class="px-5"><?php echo e($ll->title); ?> <span class="badge text-bg-info mx-5">Ongoing</span></p>
                              <?php else: ?>
                                <p class="px-5"><?php echo e($ll->title); ?> <span class="badge text-bg-secondary mx-5">Not Started</span></p>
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
          
           
           
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Section -->
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>