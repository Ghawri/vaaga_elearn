<?php
use App\Models\Course;
?>
<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title', 'Course Content | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Course Content</h3>
           <div class="float-right ml-2">
                    <a target="_blank"  href="<?php echo e(route('admin.courses.index')); ?>" class="btn btn-primary">Course View</a>
                </div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lesson_create')): ?>
                <div class="float-right">
                    <a href="<?php echo e(route('admin.content.create')); ?><?php if(request('course_id')): ?><?php echo e('?course_id='.request('course_id')); ?><?php endif; ?>"
                       class="btn btn-success">Add Content</a>

                </div>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-lg-6 form-group">
                    <?php echo Form::label('course_id', trans('labels.backend.lessons.fields.course'), ['class' => 'control-label']); ?>



                 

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
            </div>
            <div class="d-block">
                <ul class="list-inline">
                    <li class="list-inline-item">
                        <a href="<?php echo e(route('admin.lessons.index',['course_id'=>request('course_id')])); ?>"
                           style="<?php echo e(request('show_deleted') == 1 ? '' : 'font-weight: 700'); ?>"><?php echo e(trans('labels.general.all')); ?></a>
                    </li>
                    |
                    <li class="list-inline-item">
                        <a href="<?php echo e(trashUrl(request())); ?>"
                           style="<?php echo e(request('show_deleted') == 1 ? 'font-weight: 700' : ''); ?>"><?php echo e(trans('labels.general.trash')); ?></a>
                    </li>
                </ul>
            </div>

            <?php if(request('course_id') != "" || request('show_deleted') != ""): ?>
                <div class="table-responsive">

                    <table id="myTable"
                           class="table table-bordered table-striped <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lesson_delete')): ?> <?php if( request('show_deleted') != 1 ): ?> dt-select <?php endif; ?> <?php endif; ?>">
                        <thead>
                        <tr>
                          
                            <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                            <th><?php echo app('translator')->getFromJson('labels.backend.lessons.fields.title'); ?></th>
                            <th>Sort Order</th>
                           
                                <th><?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?> &nbsp;</th>
                        
                        </tr>
                        </thead>
                        <tbody>
                            <?php $count=0; ?>
                            <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $count++; ?>
                            <tr>
                                <td><?php echo e($count); ?></td>
                                <td><?php echo e($ct->title); ?></td>
                                <td>
                                    <input type="number" name="sort_order" value="<?php echo e($ct->sort_order); ?>" class="form-control sort_order" data-id="<?php echo e($ct->id); ?>" style="width: 80px;" >
                                </td>
                                <td>
                                    <a href="javascript:void(0)" data-id="<?php echo e($ct->id); ?>" data-name="<?php echo e($ct->title); ?>" class="btn btn-xs btn-info mb-1 editContent"><i class="icon-pencil"></i></a>

                                    
<a href="<?php echo e(route('admin.content.delete')); ?>?course_id=<?php echo e($ct->id); ?>" onclick="return confirm('Are you sure to delete?')" class="btn btn-xs btn-danger mb-1"><i class="icon-trash"></i></a>

                                </td>
                            </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>

                </div>
            <?php endif; ?>

        </div>
    </div>

<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Update Content</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
        <form method="post">
            <?php echo csrf_field(); ?>
      <div class="modal-body">
      
            <input type="hidden" name="content_id" id="content_id" >
            <input type="text" required name="content_data" id="content_data" class="form-control">
     
      </div>
      <div class="modal-footer">
       
        <input type="submit" name="submit" class="btn btn-primary" value="Update Now">
      </div>

        </form>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>

        $(document).ready(function () {
           
           $(document).on("click",".editContent",function(){
            var ccid = $(this).data("id");
            var ccon = $(this).data("name");
            $("#content_id").val(ccid);
            $("#content_data").val(ccon);

            $("#exampleModalCenter").modal('show');
           })

            $(document).on("change",".sort_order",function(){

                var sort_order = $(this).val();
                var sort_order_id = $(this).data("id");
                $.ajax({
                    url:'/user/content/sort/'+sort_order_id+"/"+sort_order,
                    type:'GET',
                    success:function(res){
                        console.log(res);
                    }
                })

            })
         

            $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: false,
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4]
                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4]
                        }
                    },
                    'colvis'
                ]
                
            });

    

          


            $(".js-example-placeholder-single").select2({
                placeholder: "<?php echo e(trans('labels.backend.lessons.select_course')); ?>",
            });
            $(document).on('change', '#course_id', function (e) {
                var course_id = $(this).val();
                window.location.href = "<?php echo e(route('admin.content.index')); ?>" + "?course_id=" + course_id
            });
        });

    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>