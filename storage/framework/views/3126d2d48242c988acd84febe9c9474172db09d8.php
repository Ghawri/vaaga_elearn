<?php $__env->startSection('title'); ?>
<title>Class History for <?php echo e($batch->name); ?> y | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap4.min.css"  />
    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
     </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class="mb-6 pb-6">
              <h3 class="mb-2"><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>!</h3>
              <h6 class="text-body fw-500 mb-3">Class History for <?php echo e($batch->name); ?> </h6>
                <div>
                    <table class="table table-nowrap mb-0">
                      <thead>
                        <tr>
                         
                          <th>Lesson</th>
                          <th>Date</th>
                          <th>Action</th>
                        </tr>
                      </thead>
   <tbody>
            <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

<tr>
    <td></td>
    <td><?php echo e(date("d M Y",strtotime($rec->updated_at))); ?></td>
    <td>
          <a href="https://asia-eu-2.meeting-recordings.com/playback/presentation/2.3/<?php echo e($rec->internal_id); ?>" target="_blank" class="btn btn-info btn-primary btn-sm">
     Watch Recording 
    
            </a>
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

<?php $__env->startSection('page_js'); ?>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript">
    $(".table").DataTable();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>