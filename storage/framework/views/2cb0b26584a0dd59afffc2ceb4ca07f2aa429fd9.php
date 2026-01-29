<?php $__env->startSection('title'); ?>
<title><?php echo e($course->title); ?> | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class=" mb-6 pb-6">
              <h3 class="mb-2"><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>!</h3>
              <h6 class="text-body fw-500 mb-3">Classes for <?php echo e($course->title); ?> </h6>
                <div>
                    <table class="table table-nowrap mb-0">
                      <thead>
                        <tr>
                         
                          <th>Batch Name</th>
                          <th>Tutor Name</th>
                          <th>Class Timing</th>
                        </tr>
                      </thead>
                      <tbody>
                         <?php $__currentLoopData = $batchlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <tr>
                           
                            <td><a href="" target="_blank"><?php echo e($b->name); ?></a></td>
                            <td><a href="javascript:void(0)"><?php echo e($b['teacher']->first_name); ?> <?php echo e($b['teacher']->last_name); ?></a></td>
                            <td><?php echo date("h:iA",strtotime(date("Y-m-d ").$b->start_time)); ?> - <?php echo date("h:iA",strtotime(date("Y-m-d ").$b->end_time)); ?>
                            <hr>
                            <?php 
                                                                                                    $days=array("Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday");
                                                                                                    $bdays=json_decode($b->occur,true);

                                                                                                    foreach($bdays as $d){
                                                                                                      echo $days[$d].", ";

                                                                                                    }

                                                                                                    ?>
                                                                                                    <hr>

                                                                                                    <?php if(!$expired): ?>
                            <?php if($b["can_join"]){ ?>
                            <p><a href="<?php echo e(route('myclass.slaunch',['id'=>$b['id'],'meetid'=>$b['api_id']])); ?>" target="_blank" class="btn btn-primary btn-sm mb-2 cnotstart" data-class="<?=$b['api_id']?>">Goto  class</a>
                             <?php }else{
                                  ?>
                                  <p>
                                      <a href="javascript:void(0)" class="btn btn-danger btn-sm cnotstart mb-2" data-class="" >Class has not started</a>
                             <?php
                                } ?>

                                      <a href="<?php echo e(route('myclass.sdownloads',['id'=>$b['id']])); ?>" class="btn btn-success btn-sm mb-2">Course Material</a>
                                      <!--<a href="<?php echo e(route('myclass.pastclass',['id'=>$b['id']])); ?>">Past Classes</a>-->
                                       <a class="btn btn-info btn-sm mb-2" href="<?php echo e(route('student-test',['id'=>$b['id'],'course_id'=>$course->id])); ?>">Available Quiz</a>
                                       <a class="btn btn-warning btn-sm mb-2" href="<?php echo e(route('lession-progress',['id'=>$b['id']])); ?>">Progress</a>
                                           <a class="btn btn-primary btn-sm mb-2" href="/user/assignments/<?php echo e($b->id); ?>">Assignments</a>
                                           <a class="btn btn-success btn-sm mb-2" href="/user/sexams/<?php echo e($b->id); ?>">Subjective Exams</a>
                                       <a class="btn btn-danger btn-sm mb-2" href="/user/pastClasses/<?php echo e($b->id); ?>">Class History</a>
                                   
                                  </p>
                                  <?php else: ?>

                                  <p class="text-danger">Your Subscription has been expired.  Kindly renew your subscription from dashboard for uninterrupted classes.</p>

                                  <?php endif; ?>
                            </td>
                          </tr>

                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </tbody>
                    </table>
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