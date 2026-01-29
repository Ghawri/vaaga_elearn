<?php
use App\Models\Category;
?>

<?php $__env->startSection('title', __('labels.backend.categories.title').' | '.app_name()); ?>

<?php $__env->startPush('after-styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('plugins/bootstrap-iconpicker/css/bootstrap-iconpicker.min.css')); ?>"/>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <?php echo Form::model($category, ['method' => 'PUT', 'route' => ['admin.categories.update', $category->id], 'files' => true,]); ?>


    <div class="alert alert-danger d-none" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
        <div class="error-list">
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline"><?php echo app('translator')->getFromJson('labels.backend.categories.edit'); ?></h3>
            <div class="float-right">
                <a href="<?php echo e(route('admin.categories.index')); ?>?parent=<?php echo e($category->parent); ?>"
                   class="btn btn-success"><?php echo app('translator')->getFromJson('labels.backend.categories.view'); ?></a>
            </div>
        </div>
        <div class="card-body">
            <div class="row ">
            <div class="col-12 col-lg-4 form-group">
                <?php echo Form::label('title', trans('labels.backend.categories.fields.name').' *', ['class' => 'control-label']); ?>

                <?php echo Form::text('name', old('name'), ['class' => 'form-control', 'placeholder' => 'Enter Category Name', 'required' => false]); ?>


            </div>

<div class="col-12 col-lg-4 form-group">
                            <label for="title" class="control-label">Parent Category</label>
                         <!--    <select class="form-control" name="parent">
                                <option value="0"></option>
                                <?php $__currentLoopData = $cats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c->id); ?>" <?php if($category->parent==$c->id){ echo 'selected'; } ?> ><?php echo e($c->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select> -->

                               <select class="form-control js-example-placeholder-single select2" required id="parent" name="parent">
                                 <option value="0" >________________</option>
                        <?php $__currentLoopData = $cats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if($category->parent==$c->id): ?> selected <?php endif; ?>>

                             <?php  

                     $crs = new Category();
                     echo $crs->findParentCat($c->id);
                     ?>

                        </option>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                        </div>
                        
                        <div class="col-12 col-lg-4 form-group">
                         <label for="boards_id" class="control-label">Boards</label>
                    <select name="boards_id" class="form-control select2 js-example-placeholder-single" required>
 <option value="0" >________________</option>
                        <?php $__currentLoopData = $boards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($b['id']); ?>"  <?php if($category->board_id==$b['id']): ?> selected <?php endif; ?>><?php echo e($b['name']); ?></option>
                        
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    </div>
        
 <div class="col-12 col-lg-4 form-group">

                    <?php echo Form::label('course_image', 'Category Image', ['class' => 'control-label','accept' => 'image/jpeg,image/gif,image/png']); ?>

                    <?php echo Form::file('course_image', ['class' => 'form-control']); ?>

                    <?php echo Form::hidden('course_image_max_size', 8); ?>

                    <?php echo Form::hidden('course_image_max_width', 4000); ?>

                    <?php echo Form::hidden('course_image_max_height', 4000); ?>

                    <?php if($category->course_image): ?>
                        <a href="<?php echo e(asset('storage/uploads/'.$category->course_image)); ?>" target="_blank"><img
                                    height="50px" src="<?php echo e(asset('storage/uploads/'.$category->course_image)); ?>"
                                    class="mt-1"></a>
                    <?php endif; ?>
                </div>
                <div class="col-12 col-lg-4 form-group">
                    <label for="ec" class="control-label">Status</label>
                    <select class="form-control" name="status">
                        <option value="1" <?php if($category->status==1){ echo 'selected'; } ?>>Active</option>
                        <option value="0" <?php if($category->status==0){ echo 'selected'; } ?>>Inactive</option>
                    </select>
                </div>
                 <div class="col-12 form-group">
                           <!--  <?php echo Form::label('title', trans('labels.backend.categories.fields.name').' *', ['class' => 'control-label']); ?>

                            <?php echo Form::text('name', old('name'), ['class' => 'form-control', 'placeholder' => trans('labels.backend.categories.fields.name'), 'required' => false]); ?> -->
                            <!--<label for="dec" class="control-label">Description</label>-->
                            <!--<input type="text" class="form-control" value="<?php echo e($category->description); ?>" name="description">-->
                            
                             <label for="dec" class="control-label">Description</label>
                            <textarea type="text" class="form-control" name="description" id="summernote" placeholder="Description"><?php echo e($category->description); ?></textarea>
                            
                        </div> 
                         <div class="col-12 form-group">
                            
                            <label for="dec" class="control-label">Meta Title</label>
                            <textarea type="text" class="form-control" name="meta_title" id="" placeholder="Meta Title"><?php echo e($category->meta_title); ?></textarea>
                        </div>
                        <div class="col-12 form-group">
                            
                            <label for="dec" class="control-label">Meta Description</label>
                            <textarea type="text" class="form-control" name="meta_description" id="" placeholder="Meta Description"><?php echo e($category->meta_description); ?></textarea>
                        </div>
                        
                        <div class="col-12 form-group">
                            
                            <label for="dec" class="control-label">Meta Keyword</label>
                            <textarea type="text" class="form-control" name="meta_keyword" id="" placeholder="Meta Keyword"><?php echo e($category->meta_keyword); ?></textarea>
                        </div>
            <div class="col-12 form-group text-center">

                <?php echo Form::submit(trans('strings.backend.general.app_save'), ['class' => 'btn mt-auto  btn-danger']); ?>

            </div>
        </div>
        </div>
    </div>
    <?php echo e(html()->form()->close()); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script src="<?php echo e(asset('plugins/bootstrap-iconpicker/js/bootstrap-iconpicker.bundle.min.js')); ?>"></script>

    <script>
        var icon = 'fas fa-bomb';
        <?php if($category->icon != ""): ?>
                icon = "<?php echo e($category->icon); ?>";
        <?php endif; ?>
        $('#icon').iconpicker({
            cols: 10,
            icon: icon,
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

        $(document).on('change', '#icon_type', function () {

            if ($(this).val() == 1) {
                $('.upload-image-wrapper').parent('.col-12').removeClass('d-none')

                $('.upload-image-wrapper').removeClass('d-none');
                $('.select-icon-wrapper').addClass('d-none')
            } else if ($(this).val() == 2) {
                $('.upload-image-wrapper').parent('.col-12').removeClass('d-none')

                $('.upload-image-wrapper').addClass('d-none');
                $('.select-icon-wrapper').removeClass('d-none')
            } else {
                $('.upload-image-wrapper').parent('.col-12').addClass('d-none')
                $('.upload-image-wrapper').addClass('d-none');
                $('.select-icon-wrapper').addClass('d-none');


            }
        })

    </script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>