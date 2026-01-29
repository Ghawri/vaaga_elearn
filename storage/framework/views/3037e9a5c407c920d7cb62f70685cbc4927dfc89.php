<?php $__env->startSection('title', __('Boards').' | '.app_name()); ?>

<?php $__env->startPush('after-styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('plugins/bootstrap-iconpicker/css/bootstrap-iconpicker.min.css')); ?>"/>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Create Boards</h3>
            <div class="float-right">
                <a href="<?php echo e(route('admin.boards.index')); ?>"
                   class="btn btn-success"><?php echo app('translator')->getFromJson('labels.backend.categories.view'); ?></a>

            </div>
        </div>
        <div class="card-body">

            <div class="row">
                <div class="col-12">

                    <?php echo Form::open(['method' => 'POST', 'route' => ['admin.boards.store'], 'files' => true,]); ?>


                    <div class="row ">
                        <div class="col-12 col-lg-6 form-group">
                            <?php echo Form::label('title', trans('labels.backend.categories.fields.name').' *', ['class' => 'control-label']); ?>

                            <?php echo Form::text('name', old('name'), ['class' => 'form-control', 'placeholder' => trans('labels.backend.categories.fields.name'), 'required' => false]); ?>


                        </div>


                      
 <div class="col-12 col-lg-6 form-group">
                    <?php echo Form::label('course_image', 'Board Image', ['class' => 'control-label']); ?>

                    <?php echo Form::file('course_image',  ['class' => 'form-control', 'accept' => 'image/jpeg,image/gif,image/png']); ?>

                    <?php echo Form::hidden('course_image_max_size', 8); ?>

                    <?php echo Form::hidden('course_image_max_width', 4000); ?>

                    <?php echo Form::hidden('course_image_max_height', 4000); ?>


                </div>
               


                        <div class="col-12 form-group text-center">

                            <?php echo Form::submit(trans('strings.backend.general.app_save'), ['class' => 'btn mt-auto  btn-danger']); ?>

                        </div>
                    </div>

                    <?php echo Form::close(); ?>



                </div>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script src="<?php echo e(asset('plugins/bootstrap-iconpicker/js/bootstrap-iconpicker.bundle.min.js')); ?>"></script>

    <script>
        $(document).ready(function () {
            $('#icon').iconpicker({
                cols: 10,
                icon: 'fas fa-bomb',
                iconset: 'fontawesome5',
                labelHeader: '{0} of {1} pages',
                labelFooter: '{0} - {1} of {2} icons',
                placement: 'bottom', // Only in button tag
                rows: 5,
                search: true,
                searchText: 'Search',
                selectedClass: 'btn-success',
                unselectedClass: ''
            });


        })

    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>