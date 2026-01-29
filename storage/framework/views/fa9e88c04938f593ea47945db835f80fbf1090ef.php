<?php $__env->startSection('title', __('Training') . ' | ' . app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Enquiries</h3>
            <div class="float-right">
               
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
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Eamil</th>
                                    <th>Grade</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                                <?php
                                $sl = 1;
                                ?>
                                <?php $__currentLoopData = $enquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enquiry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($sl++); ?></td>
                                    <td><?php echo e($enquiry->name); ?></td>
                                    <td><?php echo e($enquiry->mobile); ?></td>
                                    <td><?php echo e($enquiry->email); ?></td>
                                    <td><?php echo e($enquiry->grade); ?></td>
                                    <td>
                                        <a href="javascript:void(0)" class="btn btn-primary openModal"
                                        data-id="<?php echo e($enquiry->id); ?>"
                                        data-name="<?php echo e($enquiry->name); ?>"
                                        data-mobile="<?php echo e($enquiry->mobile); ?>"
                                        data-email="<?php echo e($enquiry->email); ?>"
                                        data-grade="<?php echo e($enquiry->grade); ?>"
                                        data-insterested="<?php echo e($enquiry->insterested); ?>"
                                        data-gender="<?php echo e($enquiry->gender); ?>"
                                        >View</a>
                                        <a href="?del=<?php echo e($enquiry->id); ?>" onclick="return confirm('Are you sure you want to delete Enquiry Data?');" class="btn btn-xs btn-danger mb-1">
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
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="trainigModalLabel">Enquiry ref: <span id="enquryId"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            
                <div class="modal-body">
                    <div class="row">
    <div class="contact-info mb-2 col-md-4">
        <div class="form-group">
            <label for="name">Name</label><span class="text-danger">*</span>
            <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" class="form-control" maxlength="191" required>
        </div>
    </div>

    <div class="contact-info mb-2 col-md-4">
        <div class="form-group">
            <label for="grade">Grade</label><span class="text-danger">*</span>
            <input type="text" name="grade" id="grade" value="<?php echo e(old('grade')); ?>" class="form-control" maxlength="191" required>
        </div>
    </div>

    <div class="contact-info mb-2 col-md-4">
        <div class="form-group">
            <label for="mobile">Phone number</label><span class="text-danger">*</span>
            <input type="tel" name="mobile" id="mobile" class="form-control" min="0" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="10" pattern="\d{10}" required value="<?php echo e(old('mobile')); ?>">
        </div>
    </div>

    <div class="contact-info mb-2 col-md-4">
        <div class="form-group">
            <label for="email">Email id</label><span class="text-danger">*</span>
            <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" class="form-control" maxlength="191" required>
        </div>
    </div>

    <div class="contact-info mb-2 col-md-4">
        <div class="form-group">
            <label for="insterested">Interested for (which course)</label><span class="text-danger">*</span>
            <input type="text" name="insterested" id="insterested" value="<?php echo e(old('insterested')); ?>" class="form-control" maxlength="191" required>
        </div>
    </div>

    <div class="contact-info mb-2 col-md-4">
        <div class="mb-3">
            <label>Gender</label><span class="text-danger">*</span>
            <div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderMale" value="male" required>
                    <label class="form-check-label" for="genderMale">Male</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="female" required>
                    <label class="form-check-label" for="genderFemale">Female</label>
                </div>
            </div>
        </div>
    </div>

</div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary closeModal">Close</button>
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
       $(document).on('click', '.openModal', function() {
    $('#enquryId').text($(this).data('id'));

    $('#name').val($(this).data('name'));
    $('#grade').val($(this).data('grade'));
    $('#mobile').val($(this).data('mobile'));
    $('#email').val($(this).data('email'));
    $('#insterested').val($(this).data('insterested'));
    $('#genderMale').prop('checked', $(this).data('gender') === 'male');
    $('#genderFemale').prop('checked', $(this).data('gender') === 'female');

    // Show the modal
    $('#trainigModal').modal('show');
});
$(document).on('click','.closeModal', function(){
    $('#trainigModal').modal('hide');
});
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>