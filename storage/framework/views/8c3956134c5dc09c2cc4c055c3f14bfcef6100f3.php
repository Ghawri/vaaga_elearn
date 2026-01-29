<?php
use App\Models\Course;
?>

<?php $__env->startSection('title', __('labels.backend.lessons.title').' | '.app_name()); ?>

<?php $__env->startPush('after-styles'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')); ?>">
    <style>
        .select2-container--default .select2-selection--single {
            height: 35px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 35px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 35px;
        }

        .bootstrap-tagsinput {
            width: 100% !important;
            display: inline-block;
        }

        .bootstrap-tagsinput .tag {
            line-height: 1;
            margin-right: 2px;
            background-color: #2f353a;
            color: white;
            padding: 3px;
            border-radius: 3px;
        }

    </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php echo Form::open(['method' => 'POST', 'route' => ['admin.lessons.store'], 'files' => true,]); ?>

    <?php echo Form::hidden('model_id',0,['id'=>'lesson_id']); ?>


    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0"><?php echo app('translator')->getFromJson('labels.backend.lessons.create'); ?></h3>
            <div class="float-right">
                 <?php if(request('course_id')): ?>

<a target="_blank" href="/user/content?course_id=<?php echo e(request('course_id')); ?>"
                       class="btn btn-primary">Course Content</a>

                    <?php endif; ?>
                <a href="<?php echo e(route('admin.lessons.index')); ?>"
                   class="btn btn-success"><?php echo app('translator')->getFromJson('labels.backend.lessons.view'); ?></a>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-6 col-lg-6 form-group">
                    <?php echo Form::label('course_id', trans('labels.backend.lessons.fields.course'), ['class' => 'control-label']); ?>

                    <!-- <?php echo Form::select('course_id', $courses,  (request('course_id')) ? request('course_id') : old('course_id'), ['class' => 'form-control select2']); ?> -->


                    <select class="form-control js-example-placeholder-single select2" id="course_id" name="course_id">
                        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k); ?>" <?php if(request('course_id')==$k): ?> selected <?php endif; ?>>

                             <?php 

                     $crs = new Course();
                     echo $crs->getCouseNameWithCat($k);
                     ?>

                        </option>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                    
                </div>
                  <div class="col-6 col-lg-6 form-group">
                   
                    <label class="control-label" for="course_id">Course content*</label>
                    <select class="form-control js-example-placeholder-singlex select2" required="required" name="content_id" id="content_id">
                        <option></option>
                        <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ct->id); ?>" <?php if(request('content_id')==$ct->id){ echo "selected"; } ?> ><?php echo e($ct->title); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-12 col-lg-6 form-group">
                    <?php echo Form::label('title', trans('labels.backend.lessons.fields.title').'*', ['class' => 'control-label']); ?>

                    <?php echo Form::text('title', old('title'), ['class' => 'form-control', 'placeholder' => trans('labels.backend.lessons.fields.title'), 'required' => '']); ?>

                </div>
            </div>

            <div class="row">
                <div class="col-12 col-lg-6 form-group">
                    <?php echo Form::label('slug',trans('labels.backend.lessons.fields.slug'), ['class' => 'control-label']); ?>

                    <?php echo Form::text('slug', old('slug'), ['class' => 'form-control', 'placeholder' => trans('labels.backend.lessons.slug_placeholder')]); ?>


                </div>
                <div class="col-12 col-lg-6 form-group">
                    <?php echo Form::label('lesson_image', trans('labels.backend.lessons.fields.lesson_image').' '.trans('labels.backend.lessons.max_file_size'), ['class' => 'control-label']); ?>

                    <?php echo Form::file('lesson_image', ['class' => 'form-control' , 'accept' => 'image/jpeg,image/gif,image/png']); ?>

                    <?php echo Form::hidden('lesson_image_max_size', 8); ?>

                    <?php echo Form::hidden('lesson_image_max_width', 4000); ?>

                    <?php echo Form::hidden('lesson_image_max_height', 4000); ?>


                </div>
                  <div class="col-12 col-lg-6 form-group">
                    <?php echo Form::label('duration','Duration(HH:MM:SS)', ['class' => 'control-label']); ?>

                    <?php echo Form::text('duration', old('duration'), ['class' => 'form-control', 'placeholder' => '00:00:00','pattern'=>'[0-9]{2}:[0-9]{2}:[0-9]{2}']); ?>


                </div>
            </div>

            <div class="row">
                <div class="col-12 form-group">
                    <?php echo Form::label('short_text', trans('labels.backend.lessons.fields.short_text'), ['class' => 'control-label']); ?>

                    <?php echo Form::textarea('short_text', old('short_text'), ['class' => 'form-control ', 'placeholder' => trans('labels.backend.lessons.short_description_placeholder')]); ?>


                </div>
            </div>
            <div class="row">
                <div class="col-12 form-group">
                    <?php echo Form::label('full_text', trans('labels.backend.lessons.fields.full_text'), ['class' => 'control-label']); ?>

                    <?php echo Form::textarea('full_text', old('full_text'), ['class' => 'form-control editor', 'placeholder' => '','id' => 'editor']); ?>


                </div>
            </div>
            <div class="row">
                <div class="col-12 form-group">
                    <?php echo Form::label('downloadable_files', trans('labels.backend.lessons.fields.downloadable_files').' '.trans('labels.backend.lessons.max_file_size'), ['class' => 'control-label']); ?>

                    <?php echo Form::file('downloadable_files[]', [
                        'multiple',
                        'class' => 'form-control file-upload',
                        'id' => 'downloadable_files',
                        'accept' => "image/jpeg,image/gif,image/png,application/msword,audio/mpeg,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/vnd.ms-powerpoint,application/pdf,video/mp4"
                        ]); ?>

                    <div class="photo-block">
                        <div class="files-list"></div>
                    </div>

                </div>
            </div>
            <div class="row">
                <div class="col-12 form-group">
                    <?php echo Form::label('pdf_files', trans('labels.backend.lessons.fields.add_pdf'), ['class' => 'control-label']); ?>

                    <?php echo Form::file('add_pdf', [
                        'class' => 'form-control file-upload',
                         'id' => 'add_pdf',
                        'accept' => "application/pdf"

                        ]); ?>

                </div>
            </div>

            <div class="row">
                <div class="col-12 form-group">
                    <?php echo Form::label('audio_files', trans('labels.backend.lessons.fields.add_audio'), ['class' => 'control-label']); ?>

                    <?php echo Form::file('add_audio', [
                        'class' => 'form-control file-upload',
                         'id' => 'add_audio',
                        'accept' => "audio/mpeg3"

                        ]); ?>

                </div>
            </div>


            <div class="row">
                <div class="col-md-12 form-group">
                    <?php echo Form::label('add_video', trans('labels.backend.lessons.fields.add_video'), ['class' => 'control-label']); ?>


                    <?php echo Form::select('media_type', ['youtube' => 'Youtube'],null,['class' => 'form-control', 'placeholder' => 'Select One','id'=>'media_type' ]); ?>


                    <?php echo Form::text('video', old('video'), ['class' => 'form-control mt-3 d-none', 'placeholder' => trans('labels.backend.lessons.enter_video_url'),'id'=>'video'  ]); ?>



                    <?php echo Form::file('video_file', ['class' => 'form-control mt-3 d-none', 'placeholder' => trans('labels.backend.lessons.enter_video_url'),'id'=>'video_file'  ]); ?>


                    <?php echo app('translator')->getFromJson('labels.backend.lessons.video_guide'); ?>

                </div>
            </div>

            <div class="row">

                <div class="col-4 col-lg-3 form-group">
                    <div class="checkbox">
                        <?php echo Form::hidden('published', 0); ?>

                        <?php echo Form::checkbox('published', 1, false, []); ?>

                        <?php echo Form::label('published', trans('labels.backend.lessons.fields.published'), ['class' => 'checkbox control-label font-weight-bold']); ?>

                    </div>
                </div>
                  <div class="col-4 col-lg-3 form-group">
                    <div class="checkbox">
                        <?php echo Form::hidden('free_lesson', 0); ?>

                        <?php echo Form::checkbox('free_lesson', 1, false, []); ?>

                        <?php echo Form::label('free_lesson', 'Free Lesson', ['class' => 'checkbox control-label font-weight-bold']); ?>

                    </div>
                </div>
                <div class="col-12  text-left form-group">
                    <?php echo Form::submit(trans('strings.backend.general.app_save'), ['class' => 'btn  btn-danger']); ?>

                </div>
            </div>
        </div>
    </div>

    <?php echo Form::close(); ?>




<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script src="<?php echo e(asset('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('/vendor/unisharp/laravel-ckeditor/ckeditor.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('/vendor/unisharp/laravel-ckeditor/adapters/jquery.js')); ?>"></script>
    <script src="<?php echo e(asset('/vendor/laravel-filemanager/js/lfm.js')); ?>"></script>
    <script>
        // $('.editor').each(function () {

        //     CKEDITOR.replace($(this).attr('id'), {
        //         filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
        //         filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token=<?php echo e(csrf_token()); ?>',
        //         filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
        //         filebrowserUploadUrl: '/laravel-filemanager/upload?type=Files&_token=<?php echo e(csrf_token()); ?>',
        //         extraPlugins: 'smiley,lineutils,widget,codesnippet,prism',
        //     });

        // });

        var uploadField = $('input[type="file"]');

        $(document).on('change', 'input[name="lesson_image"]', function () {
            var $this = $(this);
            $(this.files).each(function (key, value) {
                if (value.size > 5000000) {
                    alert('"' + value.name + '"' + 'exceeds limit of maximum file upload size')
                    $this.val("");
                }
            })
        });

         $(document).on('change', '#media_type', function () {
            if ($(this).val()) {
                if ($(this).val() != 'upload') {
                    $('#video').removeClass('d-none').attr('required', true)
                    $('#video_file').addClass('d-none').attr('required', false)
                } else if ($(this).val() == 'upload') {
                    $('#video').addClass('d-none').attr('required', false)
                    $('#video_file').removeClass('d-none').attr('required', true)
                }
            } else {
                $('#video_file').addClass('d-none').attr('required', false)
                $('#video').addClass('d-none').attr('required', false)
            }
        })
         $(".js-example-placeholder-singlex").select2({
                placeholder: "Select course content",
            });
 $(document).on('change', '#course_id', function (e) {
                var course_id = $(this).val();
                window.location.href = "<?php echo e(route('admin.lessons.create')); ?>" + "?course_id=" + course_id
            });
    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>