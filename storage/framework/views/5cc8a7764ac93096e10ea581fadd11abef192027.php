<?php $__env->startSection('title'); ?>
<title>Certificates| <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style>
    .demo_box {
    background: #ffeb3b24;
    padding: 0px 8px;
    border-radius: 8px;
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
                 <?php echo $__env->make('includes.partials.messages', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>

              <h3 class="mb-4">My Certificates</h3>
                
                     
                <div class="demo_box"> 
                <h6 class="text-body fw-500 mb-3 pt-3 text-primary"></h6>
                    <table class="table table-nowrap mb-0">
                        <thead>
                            <tr>
                                 <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.certificates.fields.course_name'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.certificates.fields.progress'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.certificates.fields.action'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php if(count($certificates) > 0): ?>
                            <?php $__currentLoopData = $certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$certificate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $key++; ?>
<tr>
<td><?php echo e($key); ?></td>
                                        <td><?php echo e($certificate->name); ?></td>
                                        <td>100%</td>

<td>
	
	<a class="btn btn-success btn-sm" href="<?php echo e(asset('storage/certificates/'.$certificate->url)); ?>" target="_blank"><?php echo app('translator')->getFromJson('labels.backend.certificates.view'); ?></a>
	<a class="btn btn-primary btn-sm" href="<?php echo e(route('admin.certificates.download',['certificate_id'=>$certificate->id])); ?>" target="_blank"><?php echo app('translator')->getFromJson('labels.backend.certificates.download'); ?></a>

</td>
  
</tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
   <?php else: ?>

<tbody>
	<tr>
		<td>No data found</td>
	</tr>
</tbody>
  <?php endif; ?>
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