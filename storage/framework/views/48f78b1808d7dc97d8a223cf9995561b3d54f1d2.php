<?php
use App\Models\Course;
use App\Models\Batch;
use App\Models\Earning;
use App\Models\Recording;

?>
<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Batch list'.' | '.app_name()); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
   <div class="card-header">
      <h3 class="page-title float-left mb-0">Batch list</h3>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('course_create')): ?>
      <div class="float-right">
         <a href="<?php echo e(route('admin.batch.create')); ?>"
            class="btn btn-success"><?php echo app('translator')->getFromJson('strings.backend.general.app_add_new'); ?></a>
      </div>
      <?php endif; ?>
   </div>
   <div class="card-body">
      <div class="table-responsive">
         <table id="myTable" class="table table-bordered table-striped dt-select ">
            <thead>
               <tr>
                  <th style="text-align:center;"><input type="checkbox" class="mass" id="select-all"/>
                  </th>
                  <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                  <th>Batch Name</th>
                  <th>Course Name</th>
                  <th>Completion</th>
                  <th>Batch Duration</th>
                  <th>Batch class time</th>
                  <th>Batch Days</th>
                  <th>Expenses</th>
                  <td>Join</td>
                  <th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
               </tr>
            </thead>
            <tbody>
               <?php $count=0; ?>
               
               <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <?php if($l->name): ?>
               <?php $count++; ?>
               <tr data-entry-id="1" role="row" class="odd">
                  <td class="text-center">
                     <input type="checkbox" class="single" name="id[]" value="1">
                  </td>
                  <td><?=$count?></td>
                  <td><?php echo e($l->name); ?></td>
                  <td>
                     <?php 

                     $crs = new Course();
                     echo $crs->getCouseNameWithCat($l->course->id);
                     ?>

                   </td>
                  <td><?php
          $lo = new Batch;
          $ar = $lo->bacthCompletion($l->id);
           ?>

           <?php if($l->is_completed == '0'): ?>

              <?php echo e($ar['completed']); ?>/<?php echo e($ar['total']); ?>

              <?php if($ar['total']!=0): ?>
               (<?php echo e(floor($ar['completed']*100/$ar['total'])); ?>%)
              <?php endif; ?>

           <?php else: ?>

         <span  class="badge badge-success">Completed</span>

           <?php endif; ?>

        </td>
                  <td><?php echo e($l->start_date); ?> - <?php echo e($l->end_date); ?></td>
                  <td><?php echo e($l->start_time); ?> - <?php echo e($l->end_time); ?></td>
                  <td>
                     <?php
                        $days=array("Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday");
                        $wdays=json_decode($l->occur,true);
                        foreach($wdays as $wd){
                         echo $days[$wd].", ";
                        
                        }
                        
                        ?>
                  </td>

                  <td>
                     <?php
                     $ern = new Earning();
                     $rp = $ern->totalEarningsBatch(0,$l->id);
                      ?>
                     ₹<?php echo e(number_format($rp)); ?>

                  </td>
                  <td>
                 <?php
                 $meetid=Recording::where("parent",$l->parent_api_class_id)->where("created_at",">=",date("Y-m-d 00:00:00"))->orderBy("id","desc")->first();
            if($meetid){
                $l["can_join"]=true;
                $l["api_id"]=$meetid->api_class_id;

            }else{
                $l["can_join"]=false;
                $l["api_id"]=""; 
            }
            
                 
                 if($l["can_join"]){ ?>
                            <p><a href="<?php echo e(route('myclass.slaunch',['id'=>$l['id'],'meetid'=>$l['api_id']])); ?>" target="_blank" class="btn btn-primary btn-sm mb-2 cnotstart" data-class="<?=$l['api_id']?>">Goto  class</a>
                             <?php }else{
                                  ?>
                                  <p>
                                      <a href="javascript:void(0)" class="btn btn-danger btn-sm cnotstart mb-2" data-class="" >Class has not started</a>
                             <?php
                                } ?>
                  </td>
                  <td>
                
              
                
                     <a href="<?php echo route('admin.batch.batchassign', ['id' => $l->id]); ?>" class="btn btn-xs btn-primary mb-1"><i class="icon-plus"></i></a>
                     <a href="<?php echo route('admin.batch.edit', ['id' => $l->id]); ?>" class="btn btn-xs btn-info mb-1"><i class="icon-pencil"></i></a>
                     <a href="<?php echo route('admin.batch.delete', ['id' => $l->id]); ?>" onclick="return confirm('Do you really want to delete this batch')" class="btn btn-xs btn-danger mb-1"><i class="fa fa-trash"></i></a>
                     <!-- <a href="javascript:void(0)" data-batch="<?php echo e($l->id); ?>"    class="btn btn-xs btn-warning mb-1 notify"><i class="icon-bell"></i></a> -->

                     <a class="btn btn-info btn-sm mb-1" href="/user/batch/batch-progress-list/<?php echo e($l->id); ?>">Progress</a>
                     <a class="btn btn-primary btn-sm mb-1" href="/user/batch/batch-recordings/<?php echo e($l->id); ?>">Recordings</a>
                     <a class="btn btn-secondary btn-sm mb-1" href="/user/batch/batch-feedback/<?php echo e($l->id); ?>">Feedbacks</a>
                     <a class="btn btn-primary btn-sm mb-1" href="/user/myclass/assignment/<?php echo e($l->id); ?>">Assignments</a>
                     <a class="btn btn-primary btn-sm mb-1" href="/user/myclass/upload/<?php echo e($l->id); ?>">Study Material</a>
                     <a class="btn btn-primary btn-sm mb-1" href="/user/myclass/exam/<?php echo e($l->id); ?>">Subjective Exams</a>
                     <a class="btn btn-success btn-sm mb-1" href="/user/myclass/fees/<?php echo e($l->id); ?>">Fees</a>
                     <a class="btn btn-info btn-sm mb-1" href="/user/myclass/attend/<?php echo e($l->id); ?>">Attendance</a>

                     <?php if($l->is_completed == '0'): ?>

                        <a class="btn btn-primary btn-sm mb-1" onclick="return confirm('Do you want to mark this batch as completed? Once marked completed can not be changed.')" href="/user/batch/batch-is-completed/<?php echo e($l->id); ?>">Mark Completed</a>


                     <?php endif; ?>


                     

                  </td>
               </tr>
               <?php endif; ?>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
         </table>
      </div>
   </div>
</div>
<div class="modal fade" id="lessionModal" tabindex="-1" role="dialog" aria-labelledby="lessionTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="lessionTitle">Notify Batch Students</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-12">
                  <div class="form-group">
                     <label>Enter Title</label>
                     <input type="text" id="ntitle" name="title" class="form-control" />
                  </div>
               </div>
               <div class="col-12">
                  <div class="form-group">
                     <label>Enter Message</label>
                     <input type="text" id="nmsg" name="msg" class="form-control" />
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary notify-now">Notify</button>
         </div>
      </div>
   </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('after-scripts'); ?>
<script>
   $('#myTable').DataTable();
   var bid="";
   
   $(".notify").on("click",function(){
       bid = $(this).data("batch");
        $("#lessionModal").modal("show");
   })
   
   $(document).on("click",".notify-now",function(){
       var title = $("#ntitle").val();
        var msg = $("#nmsg").val();
        
        
        $(".notify-now").html("Please wait...");
        $.ajax({
            url:'/user/batches/onesignal',
            type:'POST',
            data:{bid:bid,msg:msg,title:title,_token:'<?=csrf_token()?>'},
            success:function(res){
                if(res.success){
                   $("#ntitle").val("");
                   $("#nmsg").val("");
                   $("#lessionModal").modal("hide");
                   alert("Notification sent succesfully");
                   
                }else{
                     $(".notify-now").html("Notify");
                   alert(res.message)   
                }
            },
            error:function(){
                $(".notify-now").html("Notify");
                alert("Unable to send notification")
            }
        })
        
        
   })
   
   
       
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>