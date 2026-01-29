<?php $__env->startSection('title', __('labels.backend.Achievement.title').' | '.app_name()); ?>




<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-sm-5">
                    <h3 class="page-title d-inline">Achievement</h3>
                </div>
            </div>
        </div>
<form method="post" action="">
    <?php echo csrf_field(); ?>
        <div class="card-body">

            <div class="form-group row">
                <label class="col-md-4 form-control-label">Courses offered</label>

                <div class="col-md-8">
                    <input class="form-control" type="text" name="courses_offered" value="<?php echo e($achievement->courses_offered); ?>">

                </div>
              
            </div>
            <div class="form-group row">
                <label class="col-md-4 form-control-label" >Happy Students</label>

                <div class="col-md-8">
                    <input class="form-control" type="text" name="happy_students" value="<?php echo e($achievement->happy_students); ?>">

                </div>
              

            </div>
            <div class="form-group row">

                <label class="col-md-4 form-control-label">Expert Tutor</label>

                <div class="col-md-8">
                    <input class="form-control" type="text" name="expert_tutor" value="<?php echo e($achievement->expert_tutor); ?>">

                </div>
               
            </div>
            <div class="form-group row">

                <label class="col-md-4 form-control-label">Hours taught</label>

                <div class="col-md-8">
                    <input class="form-control" type="text" name="hours_taught" value="<?php echo e($achievement->hours_taught); ?>">

                </div>
               
            </div>
            
            <input type="hidden" name="achievement_id" value="<?php echo e($achievement->id); ?>">
           
           
        </div>
        <div class="card-footer clearfix">
            <div class="row">
                
                <div class="col text-right">
                    <button class="btn btn-success pull-right" type="submit">Update</button>
                </div><!--col-->
            </div><!--row-->
        </div><!--card-footer-->
        </form>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>

        $(document).ready(function () {
            
            $('#myTable').DataTable();
        });

    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>