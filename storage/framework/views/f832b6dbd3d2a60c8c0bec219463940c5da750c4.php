<?php $__env->startSection('title', __('Student').' | '.app_name()); ?>
<?php $__env->startPush('after-styles'); ?>
<style>
    table th {
        width: 20%;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

    <div class="card">

        <div class="card-header">
            <h3 class="page-title d-inline mb-0">Student</h3>
            <div class="float-right">
                <a href="<?php echo e(route('admin.students.index')); ?>"
                   class="btn btn-success">View</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.access.users.tabs.content.overview.avatar'); ?></th>
                            <!-- <td><img src="/<?php echo e($student->avatar_location); ?>" class="user-profile-image" style="height:80px;" /></td> -->
                            <td><img src= "<?php echo e($student->picture); ?>"   onerror="this.src='/profile-user.png'" style="height:35px;width:35px;border-radius: 50%;" /></td>
                        </tr>

                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.access.users.tabs.content.overview.name'); ?></th>
                            <td><?php echo e($student->first_name); ?> <?php echo e($student->middle_name); ?> <?php echo e($student->last_name); ?></td>
                        </tr>
                        
                        <!-- <tr>
                            <th>Title</th>
                            <td><?php echo e($student->title); ?></td>
                        </tr> -->

                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.access.users.tabs.content.overview.email'); ?></th>
                            <td><?php echo e($student->email); ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.access.users.tabs.content.overview.status'); ?></th>
                            <td><?php echo $student->status_label; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.general_settings.user_registration_settings.fields.gender'); ?></th>
                            <td><?php echo $student->gender; ?></td>
                        </tr>
                        <tr>
                            <th>Phone </th>
                            <td><?php echo e($student->phone); ?></td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td><?php echo e($student->dob); ?></td>
                        </tr>
                        <tr>
                            <th>Country </th>
                            <td><?php echo e($student->country); ?></td>
                        </tr>
                        <tr>
                            <th>State </th>
                            <td><?php echo e($student->state); ?></td>
                        </tr>
                        <tr>
                            <th>City </th>
                            <td><?php echo e($student->city); ?></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td><?php echo e($student->address); ?></td>
                        </tr>
                        <tr>
                            <th>Pincode</th>
                            <td><?php echo e($student->pincode); ?></td>
                        </tr>
                       
                    </table>
                </div>
            </div><!-- Nav tabs -->
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>