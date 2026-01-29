<?php $__env->startSection('title'); ?>
<title>Lesson| <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
</div>

<style type="text/css">
    a.dropdown-itemx {
    display: inline;
}
a.dropdown-itemx i {
    font-size: 20px;
}
</style>
<?php 

$icons = array(

"image/png"=>"ti-image",
"lesson_pdf"=>"bi-file-pdf",
"upload"=>"ti-video-camera",
"lesson_audio"=>"bi-optical-audio-fill",
"youtube"=>"bi-youtube",

);

?>
<div class="col-lg-8 col-xl-9">
   <div class="profile-content-area my-6 card card-body">
      <div class="border-bottom mb-6 pb-6">
         <h3 class="mb-2"><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>!</h3>
         <h6 class="text-body fw-500 mb-3">Course Content for <?php echo e($course->title); ?> </h6>
         <?php if(count($clist)  > 0): ?>
         <div class="accordion shadow" id="accordionExample_03">
            <?php $count = 0; ?>
            <?php $__currentLoopData = $clist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $count++ ?>
            <div class="accordion-item">
               <p class="m-0 accordion-header" id="heading_03_<?php echo e($count); ?>">
                  <button class="py-3 accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_03_<?php echo e($count); ?>" aria-expanded="true" aria-controls="collapse_03_1"><?php echo e($ct->title); ?></button>
               </p>
               <div id="collapse_03_<?php echo e($count); ?>" class="accordion-collapse collapse " aria-labelledby="heading_03_<?php echo e($count); ?>" data-bs-parent="#accordionExample_03">
                  <div class="accordion-body">
                     <ul style="list-style: none;">
                        <?php $__currentLoopData = $ct->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="mb-3">
                           <a href="#" class="d-flex align-items-center justify-content-between">
                           <span>
                           <img src="/frontend/assets/img/icon/play.svg" alt="" class="me-2">
                           <?php echo e($cl->title); ?>

                           </span>
                            <?php if(count($cl->media)>0): ?>
                              <?php $__currentLoopData = $cl->media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                       
                                                                                    <a class="dropdown-itemx" href="/user/download/<?php echo e($course->id); ?>/<?php echo e($cm->id); ?>" download data-id="<?php echo e($cm->id); ?>" data-file="<?php echo e($cm->file_name); ?>">
                                                                                      <i class="<?php echo e($icons[$cm->type]); ?> me-2"></i>
                                                                                    </a>
                                                                                  
                                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                            <?php endif; ?>
                         <!--   <span>
                           <?php $dur=explode(":", $cl->duration);
                             
                              
                               ?>
                           </span> -->
                           </a>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </ul>
                  </div>
               </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         </div>
         <?php endif; ?>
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