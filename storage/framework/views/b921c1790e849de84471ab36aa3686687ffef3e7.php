<?php $__env->startSection('title'); ?>
<title>Available Tests for <?php echo e($course->title); ?> | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style type="text/css">
    
    .badge-primary {
    color: #fff;
    background-color: #007bff;
}
.badge-secondary {
    color: #fff;
    background-color: #6c757d;
}
.badge-success {
    color: #fff;
    background-color: #28a745;
}
.badge-danger {
    color: #fff;
    background-color: #dc3545;
}
.badge-warning {
    color: #212529;
    background-color: #ffc107;
}
.badge-info {
    color: #fff;
    background-color: #17a2b8;
}

.badge-light {
    color: #212529;
    background-color: #f8f9fa;
}
.badge-dark {
    color: #fff;
    background-color: #343a40;
}
button.close {
    background: transparent;
    border: 0px;
}
</style>

    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class="border-bottom mb-6 pb-6">
              <h3 class="mb-2"></h3>
                <?php echo $__env->make('includes.partials.messages', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
              <h6 class="text-body fw-500 mb-3">Available Quiz for <?php echo e($course->title); ?></h6>
                <div class="row">
                    <?php if(count($test_list)>0): ?>
                    <?php $__currentLoopData = $test_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $test): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-12 card card-body mb-3">
                        
                        <h4 style="font-size: 20px;
    color: #0000008a;"><?php echo e($test->test->name); ?></h4>
                        <div style="    display: flex
;
    justify-content: start;
    gap: 36px;">
                            
                            <div>
                                 Duration: <?php echo e($test->test->duration); ?> Mins.
                            </div>
                            <div>
                                Questions: <?php echo e($test->test->total_questions); ?>

                            </div>
                           </div>
                        
                      
                       
                        <p style="text-align: right;">
                        <a href="https://exam.vaagaacademy.com/autologin/<?php echo e($batch->id); ?>/<?php echo e(Auth::user()->id); ?>" target="_blank" style="width:100px;" class="btn btn-sm btn-primary">Start Quiz</a>
                    </p>


                  

                    </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>

                     <div class="col-md-12 card card-body mb-3">
                        <center><h4>No available Quiz</h4></center>
                     </div>
                    <?php endif; ?>
                   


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