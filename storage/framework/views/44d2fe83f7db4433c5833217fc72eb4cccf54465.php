<?php $__env->startSection('title'); ?>
<title>Notifications| <?php echo e(env('APP_NAME')); ?></title>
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
            <div class=" mb-6 pb-6">
                 <?php echo $__env->make('includes.partials.messages', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>

              <h3 class="mb-2">Notifications</h3>
               
       <?php if(count($notifications)>0): ?>      
              
  <div>
                    <table class="table table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $count=0 ?>
                        <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $count++ ?>
                            <tr>
                                <td><?php echo e($count); ?></td>
                                <?php if($item->notification): ?>
                                <td><?php echo e($item->notification->title); ?></td>
                                <td><?php echo e(date("d M Y",strtotime($item->created_at))); ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm viewm" data-title="<?php echo e($item->notification->title); ?>" data-msg="<?php echo e($item->notification->message); ?>" href="javascript:void(0)">View</a>
                                   
                                    
                                </td>
                                <?php else: ?>
<td><?php echo e($item->title); ?></td>
                                <td><?php echo e(date("d M Y",strtotime($item->created_at))); ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm viewm" data-title="<?php echo e($item->title); ?>" data-msg="<?php echo e($item->message); ?>" href="javascript:void(0)">View</a>
                                   
                                    
                                </td>
                                <?php endif; ?>
                                
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </tbody>
                    </table>
                </div>

                <?php else: ?>

<div>
    <center>No notifications found.</center>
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
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
      
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('page_js'); ?>

<script type="text/javascript">
     $(document).on("click",".viewm",function(){
            $(".modal-title").html($(this).data("title"));
            $(".modal-body").html($(this).data("msg"));
            $("#exampleModalCenter").modal('show');

          })

$(document).on("click","button[data-dismiss]",function(){
$("#exampleModalCenter").modal('hide');

})

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>