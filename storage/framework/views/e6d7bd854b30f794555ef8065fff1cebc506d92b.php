<?php $__env->startSection('title'); ?>
<title>Downloads for <?php echo e($batch->name); ?> | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class="border-bottom mb-6 pb-6">
              <h3 class="mb-2"><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>!</h3>
              <h6 class="text-body fw-500 mb-3">Downloads for <?php echo e($batch->name); ?></h6>
                <div>
                    <table class="table table-nowrap mb-0">

                    <thead>
                    <tr>

                   

                        <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>

                        <th>Uploaded By</th>
                        <th>File Name</th>
                        <th>Upload Date</th>
                        <th>Action</th>
                        
                       
                    </tr>
                    </thead>

                   <tbody>
                       <?php $count=0; ?>
                       <?php $__currentLoopData = $downloads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                       <tr>
                         <td>
                           <?php $count++;echo $count; ?>
                         </td>
                         <td>
                          <?php if($st['teacher']): ?>
                          <?php echo e($st['teacher']->first_name); ?> <?php echo e($st['teacher']->last_name); ?>

                          <?php endif; ?>
                        </td>
                         <td><?php echo e($st->file_name); ?></td>
                         <td><?php echo date("Y-m-d",strtotime($st['created_at']));?></td>
                         <td><a href="/<?php echo e($st->file_url); ?>" download="" class="btn btn-primary"><i class="bi bi-cloud-arrow-down"></i></a></td>
                         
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