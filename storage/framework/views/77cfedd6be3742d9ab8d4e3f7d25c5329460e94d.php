<?php $__env->startSection('title'); ?>
<title>Invoices | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class="border-bottom mb-6 pb-6">
              <h3 class="mb-2">Training Content</h3>
              <h6 class="text-body fw-500 mb-3"></h6>
                <div>
                    <table class="table table-nowrap mb-0">
<thead>
<tr>
 <th>Sr_No.</th>
 <th>Title</th>
 <th>Action</th>


  </tr>
</thead>

<?php $__currentLoopData = $student_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td><?php echo e($loop->index +1); ?></td>
<td><?php echo e($list->title); ?></td>

<td>
  <a class="btn btn-success btn-sm" href="<?php echo e(asset($list->file_path)); ?>" target="_blank">View</a>
</td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  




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