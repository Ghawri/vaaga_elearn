<?php
use App\Models\Course;
?>

<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Batch list'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    

    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left">User Course Managment</h3>
          
        </div>

        <div class="card-body">
        <?php echo Form::open(['method' => 'POST', 'route' => ['admin.batch.course.save'], 'files' => true,]); ?>

            <div class="row">
                

                <div class="col-10 form-group">
                    <label for="selcourse" class="control-label">Select Course</label>
                    <select name="cid"  class="form-control select2" id="selcourse" required="">
                        <option value="">Select course</option>
                        <?php foreach($courses as $c){ 
                            $cro = new Course;


                            ?>
                        <option value="<?php echo e($c->id); ?>" <?php if($sel==$c->id){ echo "selected";} ?>><?php echo e($cro->getCouseNameWithCat($c->id)); ?></option>
<?php } ?>
                       
                        
                    </select>
                </div>
               
                    
                    <?php if($sel): ?>
                    <div class="col-10 form-group">
                    <label for="stu1" class="control-label">Students</label>
                    <select name="student[]"  class="form-control select2" multiple="" id="stu1" required="">
                                      <?php foreach($students as $s){ ?>
                        <option value="<?php echo e($s->id); ?>" <?php if(in_array($s->id, $uids)){ echo "selected";} ?>><?php echo e($s->first_name); ?> <?php echo e($s->last_name); ?>(<?php echo e($s->email); ?>)</option>
<?php } ?>
                        
                    </select>
                   
                </div>
                <?php endif; ?>
   
                </div>

           
                
            </div>

            <div class="form-group row justify-content-center">
                        <div class="col-4">
                            <?php echo e(form_cancel(route('admin.batch'), __('buttons.general.cancel'))); ?>

                            <?php echo e(form_submit(__('Submit'))); ?>

                        </div>
                    </div>
            
           
            
    </div>
  
<?php $__env->stopSection(); ?>


<?php $__env->startPush('after-scripts'); ?>
    <script>

        $(document).ready(function () {
            var route='<?=route("admin.batch.course")?>';
            $("#selcourse").on("change",function(){
                console.log($(this).val());
                if($(this).val()!=""){
                window.location.href=route+"?id="+$(this).val();
            }

            });
            $('#start_date').datepicker({
                autoclose: true,
                dateFormat: "<?php echo e(config('app.date_format_js')); ?>"
            });

            $(".js-example-placeholder-single").select2({
                placeholder: "<?php echo e(trans('labels.backend.courses.select_category')); ?>",
            });

            $(".js-example-placeholder-multiple").select2({
                placeholder: "<?php echo e(trans('labels.backend.courses.select_teachers')); ?>",
            });
        });


    </script>

<?php $__env->stopPush(); ?>


<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>