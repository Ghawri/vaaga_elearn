<?php $__env->startSection('title', __('Training') . ' | ' . app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Training</h3>
            <div class="float-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#trainigModal">
                    Add Trainig
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">

                        <table id="myTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>

                                    <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                    <th>Trainig For</th>
                                    <th>Title</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                                <?php
                                $sl = 1;
                                ?>
                                <?php $__currentLoopData = $training_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $training): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($sl++); ?></td>
                                    <td><?php echo e($training->training_for); ?></td>
                                    <td><?php echo e($training->title); ?></td>
                                    <td>
                                        <a href="<?php echo e(asset($training->file_path)); ?>" class="btn btn-primary" target="_blank">View</a>
                                        <a href="<?php echo e(route('admin.training-delete',['id'=>$training->id])); ?>" onclick="return confirm('Are you sure you want to delete Training Data?');" class="btn btn-xs btn-danger mb-1">
                                            <i class="fa fa-trash"></i>
                                          </a>
                                    </td>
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


    <div class="modal fade" id="trainigModal" role="dialog" aria-labelledby="trainigModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="trainigModalLabel">Schedule Demo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" enctype="multipart/form-data" action="<?php echo e(route('admin.training-store')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="row ">
                            <div class="col-12 col-lg-6 form-group">
                                <label for="title" class="control-label">Trainig For<span
                                        class="required">*</span></label>

                                <select required class="form-control form-select" name="training_for">
                                    <option value="">Select for....</option>
                                    <option value="tutor">Tutor</option>
                                    <option value="student">Student</option>

                                </select>

                            </div>

                            <div class="col-12 col-lg-6 form-group">
                                <label for="title" class="control-label">Title<span class="required">*</span></label>
                                <input class="form-control" required name="title" type="text">

                            </div>

                            <div class="col-12 col-lg-12 form-group">
                                <label for="title" class="control-label">File <span class="required">*</span></label>
                                <input class="form-control" name="file_upload" accept=".doc, .docx,.ppt, .pptx" type="file">
                               
                                <br>
                                <span class="required">*</span> Indicates required fields
                            </div>


                        </div>

                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Submit" class="btn btn-primary" />
                    </div>
                </form>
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