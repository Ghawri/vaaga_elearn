<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Batch list'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__rendered {
  
    max-height: 100px;
    overflow: scroll;
}
    </style>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left">Batch Assign</h3>
            
            <div class="float-right">
                 <a href="<?php echo e(route('admin.teachers_course_availability',['slot'=>$batch->cid])); ?>" target="_blank"  class="btn btn-info">Check Tutor availability</a>
                <a href="<?php echo e(route('admin.batch')); ?>"
                   class="btn btn-success">View Batches </a>
            </div>
        </div>

        <div class="card-body">
        <?php echo Form::open(['method' => 'POST', 'route' => ['admin.batch.batchassign.save'], 'files' => true,]); ?>

            <div class="row">
                

                <div class="col-10 form-group">
                    <label for="teac" class="control-label">Tutor</label>
                    <select name="teachersid"  class="form-control select2" id="teac" required="">
                        <?php foreach($teachers as $tea){ ?>
                            <?php if($tea): ?>
                        <option value="<?php echo e($tea->id); ?>" <?php if($teacher){if($teacher->tid==$tea->id){ echo "selected";}} ?>><?php echo e($tea->first_name); ?> <?php echo e($tea->last_name); ?> <?php echo e($tea->email); ?></option>
                        <?php endif; ?>
                    <?php } ?>
                        
                    </select>
                </div>
               
             
                
                    <div class="col-10 form-group">
                    <label for="stu1" class="control-label">Students</label>
                    <select name="student[]"  class="form-control select2" multiple="" id="stu1" required="">
                        <?php foreach($students as $stu){ ?>
                        <option value="<?php echo e($stu->id); ?>" <?php if(in_array($stu->id,$assigneduid)){ echo "selected";} ?> ><?php echo e($stu->first_name); ?> <?php echo e($stu->last_name); ?> <?php echo e($stu->email); ?></option>
                    <?php } ?>
                        
                    </select>
                    <input type="hidden" name="bid" value="<?php echo e($bid); ?>">
                </div>
                <div class="col-10 form-group">
                    <button id="all" type="button" role="button" class="btn btn-primary">Select All</button>
                    </div>
   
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
var toggle=true;
        $(document).ready(function () {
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
            $("#all").on("click",function(){
              if(toggle){
    $('#stu1').select2('destroy').find('option').prop('selected', 'selected').end().select2();
              }else{
                  $('#stu1').select2('destroy').find('option').prop('selected', false).end().select2();

              }
              toggle = !toggle;
            })
        });


    </script>

<?php $__env->stopPush(); ?>


<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>