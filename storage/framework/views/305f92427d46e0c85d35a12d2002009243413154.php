<?php
use App\Models\Course;
?>

<?php $__env->startSection('title'); ?>
<title>Student Dashboard| <?php echo e(env('APP_NAME')); ?></title>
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

              <h3 class="mb-2"><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>!</h3>
                 <?php if($demo_request->count()>0): ?>
                     
                <div class="demo_box"> 
                <h6 class="text-body fw-500 mb-3 pt-3 text-primary">My Demo Classes</h6>
                    <table class="table table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                <th>Course Name</th>
                                <th>Course Tutor</th>
                                <th>Demo Schedule</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $count=0 ?>
                        <?php $__currentLoopData = $demo_request; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $count++ ?>
                            <tr>
                                <td><?php echo e($count); ?></td>
                                <td>
                                    <?php if($item->course): ?>
                                    <?php echo e($item->course->title); ?>

                                    <?php endif; ?> 
                                    </td>
                                <td>
                                    <?php if($item->teacher_id): ?>
                                    <?php
                                    $teacher_name = App\Models\Auth\User::find($item->teacher_id);
                                    ?>
                                    <?php echo e($teacher_name->name); ?>

                                    <?php endif; ?>
                                    
                                </td>
                                <td>
                                    <?php if($item->demo_date_time): ?>
                                    <?php echo e(date("d M y h:iA",strtotime($item->demo_date_time))); ?>

                                    <?php endif; ?>
                                    </td>
                                <td>
                                    <?php if($item->demo_status=='started'): ?>
                                    <a class="btn btn-primary btn-sm join-demo" href="<?php echo e(route('myclass.slaunch',['id'=>$item->id,'meetid'=>$item->api_class_id])); ?>" data-id="<?php echo e($item->id); ?>">Join</a>
                                    <a class="btn btn-outline-info btn-sm" target="_blank" href="/user/demo-feedback/<?php echo e($item->id); ?>">Feedback</a>
                                    <?php else: ?>
                                    <span class="text-danger">Not Started Yet</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
               <?php endif; ?>

               <div class="msg_box">

             <?php

           
              ?>
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orderd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php if(date("Y-m-d") >= date("Y-m-d",strtotime("-7 days",strtotime($orderd->end_date)))): ?>


                            <?php 

                        

                              $expiredMsg1="";
                            $clistitems='';
                            // dd($order->items);
                             foreach($orderd->items as $key=>$item){
                            $cro = new Course();
                                       $clistitems .=$cro->getCouseNameWithCat($item->item_id).", ";

                        }
 $expiredMsg1 .= '<div class="container position-relative z-index-1 bg-dark mb-2" style="border-radius: 6px;"><div class="row align-items-center"><div class="col-lg-9 col-md-9 my-3 text-md-start text-center"><p class="text-white m-0">Your course <strong>'.$clistitems.'</strong> subscription is expiring on <strong>'.date("d M Y",strtotime($orderd->end_date)).'</strong>. Kindly renew your subscription for uninterrupted classes.</p></div><div class="col-lg-3 col-md-3 my-3 text-md-end text-center"><a class="btn btn-danger btn-sm renew" data-order="'.$orderd->id.'" href="javascript:void(0)">Renew Now</a></div></div></div></div>';
                            ?>
                       
                        <?php echo $expiredMsg1; ?>

                         <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>
       
               <?php if(count($purchased_courses)>0): ?>
<h6 class="text-body fw-500 mb-3 pt-4">My Courses</h6>
                <div>
                    <table class="table table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                <th>Course Name</th>
                                <th>Course category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $count=0 ?>
                        <?php $__currentLoopData = $purchased_courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        

                            <?php $count++ ?>
                            <tr data-order="<?php echo e($item->order->id); ?>">
                                <td><?php echo e($count); ?></td>
                                <td><a href="/course/study/<?php echo e($item->slug); ?>/" ><?php echo e($item->title); ?></a></td>
                                <td><a href="javascript:void(0)">
                                    <?php if($item->category): ?>
                                    <?php echo e($item->category->name); ?>

                                    <?php endif; ?>
                                    </a></td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="<?php echo e(route('classes.show', [$item->slug])); ?>">Classes</a>
                                    <a class="btn btn-success btn-sm" href="/course/study/<?php echo e($item->slug); ?>/">Course Content</a>
                                    
                                </td>
                                
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </tbody>
                    </table>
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


<?php $__env->startSection('page_js'); ?>

<script type="text/javascript">
    
var token = '<?php echo e(csrf_token()); ?>';

$(document).on("click",".renew",function(){
    var oid = $(this).data("order");
$(this).html("Please wait...");
$(this).attr("disabled","disabled");
    console.log(oid);
    $.ajax({
        url:'/user/renew-subscription',
        type:'POST',
        data:{oid:oid,_token:token},
        success:function(res){

            if(res.success){

                window.location.href="/pay/"+res.order_id+"?payment_for=SUBSCRIPTION"
            }else{
                alert(res.msg)
            }
        },
        error:function(){
            alert("Something went wrong");
        }
    })
})

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>