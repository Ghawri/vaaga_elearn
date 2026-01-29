<?php $__env->startSection('title'); ?>
<title>Change Password | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class="border-bottom mb-6 pb-6">
              <h3 class="mb-2"><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>!</h3>
              <h6 class="text-body fw-500 mb-3">Change Password</h6>
                <div>
                    <form action="" method="post">
      <?php echo e(csrf_field()); ?>


                                    <?php if(Session::has('flash_message')): ?>      
                              <div class="alert <?php echo e(Session::get('alert-class', 'alert-danger')); ?>"> <?php echo e(Session::get('flash_message')); ?> <i class='bx bx-close'></i>
                                <a href="#" class="close" data-dismiss="alert" aria-label="close"></a> 
                              </div>
                            <?php endif; ?>
<div class="row">
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">Old Password</label>
<input type="password" class="form-control" name="old_password" value="">
</div>
</div>
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">New Password</label>
<input type="password" class="form-control" name="new_password" value="">
</div>
</div>
<div class="col-lg-6">
<div class="form-group">
<label class="form-control-label">Password Confirmation</label>
<input type="password" class="form-control" name="password_confirmation" value="">
</div>
</div>

<div class="update-profile text-end">
<button type="submit" class="btn btn-primary">Update</button>
</div>
</div>
</form>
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