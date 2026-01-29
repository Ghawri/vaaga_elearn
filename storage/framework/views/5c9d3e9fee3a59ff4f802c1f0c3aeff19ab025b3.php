<?php $__env->startSection('title'); ?>
<title>Subjective Exam upload for <?php echo e($batch->name); ?> } | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class=" mb-6 pb-6">
              <h3 class="mb-2"><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>!</h3>
              <h6 class="text-body fw-500 mb-3">Subjective Exam for <?php echo e($batch->name); ?> </h6>
              <h6 class="text-body fw-500 mb-3">Subjective Exam Name:    <?php echo e($assig->title); ?> </h6>
                <div class="row">
                	<div class="col-md-2"></div>
                	<div class="col-md-8">
                		<?php if(!$upload): ?>
                	<form  method="post" enctype="multipart/form-data">
                		<?php echo csrf_field(); ?>

                		<input type="file" name="file" required class="form-control form-file " accept=".docx,.pdf">
                		<label class="mb-3">Only .pdf and .docx file allowed. File should be less than 10MB</label>

                		<input type="submit" name="submit" value="Upload Subjective Exam" class="btn btn-sm btn-primary">


                	</form>
                	<?php else: ?>

                	<h5>Your subjective exam has been uploaded at <?php echo e(date('d M Y',strtotime($upload->created_at))); ?></h5>

                	<?php endif; ?>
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