<?php $__env->startSection('title', __('Teacher ppt-video') . ' | ' . app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline"> PPT/Video</h3>
           
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">

                        <table id="myTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>

                                    <th style="width:50px;"><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                    <th>Title</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                           
                           <?php $__currentLoopData = $tutor_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                               
                              
                                    <tr>
                                        <td><?php echo e($loop->index +1); ?></td>
                                        <td><?php echo e($list->title); ?></td>
                                        <td><a href="<?php echo e(asset($list->file_path)); ?>" target="_blank" class="btn btn-primary">View</a></td>
                                    </tr>
                               
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script type="text/javascript">
        $('#myTable').DataTable();

        $("#select2insidemodal").select2({
            dropdownParent: $("#exampleModal")
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>