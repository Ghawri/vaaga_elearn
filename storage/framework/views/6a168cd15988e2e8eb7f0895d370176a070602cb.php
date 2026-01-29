<?php $__env->startSection('title', __('labels.backend.teachers.title').' | '.app_name()); ?>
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
            <h3 class="page-title d-inline mb-0">Tutor</h3>
            <div class="float-right">
                <a href="<?php echo e(route('admin.teachers.index')); ?>"
                   class="btn btn-success">View Tutor</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.access.users.tabs.content.overview.avatar'); ?></th>
                            <!-- <td><img src="/<?php echo e($teacher->avatar_location); ?>" class="user-profile-image" style="height:80px;" /></td> -->
                             <td><img src= "<?php echo e($teacher->picture); ?>"   onerror="this.src='/profile-user.png'" style="height:35px;width:35px;border-radius: 50%;" /></td>
                        </tr>

                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.access.users.tabs.content.overview.name'); ?></th>
                            <td><?php echo e($teacher->first_name); ?> <?php echo e($teacher->middle_name); ?> <?php echo e($teacher->last_name); ?></td>
                        </tr>
                        
                        <!-- <tr>
                            <th>Title</th>
                            <td><?php echo e($teacher->title); ?></td>
                        </tr> -->

                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.access.users.tabs.content.overview.email'); ?></th>
                            <td><?php echo e($teacher->email); ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.access.users.tabs.content.overview.status'); ?></th>
                            <td><?php echo $teacher->status_label; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.backend.general_settings.user_registration_settings.fields.gender'); ?></th>
                            <td><?php echo $teacher->gender; ?></td>
                        </tr>
                        <tr>
                            <th>Phone </th>
                            <td><?php echo e($teacher->phone); ?></td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td><?php echo e($teacher->dob); ?></td>
                        </tr>
                        <tr>
                            <th>Country </th>
                            <td><?php echo e($teacher->country); ?></td>
                        </tr>
                        <tr>
                            <th>City </th>
                            <td><?php echo e($teacher->city); ?></td>
                        </tr> 
                        <tr>
                            <th>State </th>
                            <td><?php echo e($teacher->state); ?></td>
                        </tr>

                        <?php
                            $teacherProfile = $teacher->teacherProfile?:'';
                            $payment_details = $teacher->teacherProfile?json_decode($teacher->teacherProfile->payment_details):new stdClass();
                        ?>
                        <tr>
                            <th>Highest Qualification</th>
                            <td><?php echo $teacherProfile->hig_qualification; ?></td>
                        </tr>
                        <tr>
                            <th>Total Experience</th>
                            <td><?php echo $teacherProfile->total_exp; ?> Years</td>
                        </tr>
                        <tr>
                            <th>Relevant Experience</th>
                            <td><?php echo $teacherProfile->relevant_exp; ?> Years</td>
                        </tr>
                        <tr>
                            <th>Subjects you would like to teach</th>
                            <td><?php echo $teacherProfile->subject_teach; ?></td>
                        </tr>
                        <tr>
                            <th>Grades you would like to teach</th>
                            <td><?php echo $teacherProfile->grade_teach; ?></td>
                        </tr>
                        <tr>
                            <th>Language Spoken</th>
                            <td><?php echo $teacherProfile->lang_proficiency; ?></td>
                        </tr>
                        <tr>
                            <th>Base Salary</th>
                            <td><?php echo e($teacherProfile->base_salary); ?></td>
                        </tr>
                        <tr>
                            <th>Upload latest CV</th>
                            <td> <a href="<?php echo e(asset($teacherProfile->upload_cv)); ?>" target="_blank">Download</a></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.teacher.facebook_link'); ?></th>
                            <td><?php echo $teacherProfile->facebook_link; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.teacher.twitter_link'); ?></th>
                            <td><?php echo $teacherProfile->twitter_link; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.teacher.linkedin_link'); ?></th>
                            <td><?php echo $teacherProfile->linkedin_link; ?></td>
                        </tr>
                         <tr>
                            <th>Instagram Link</th>
                            <td><?php echo $teacherProfile->instagram_link; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.teacher.payment_details'); ?></th>
                            <td><?php echo $teacherProfile->payment_method; ?></td>
                        </tr>
                        <?php if($teacherProfile->payment_method == 'bank'): ?>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.teacher.bank_details.name'); ?></th>
                            <td><?php echo $payment_details->bank_name; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.teacher.bank_details.ifsc_code'); ?></th>
                            <td><?php echo $payment_details->ifsc_code; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.teacher.bank_details.account'); ?></th>
                            <td><?php echo $payment_details->account_number; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo app('translator')->getFromJson('labels.teacher.bank_details.holder_name'); ?></th>
                            <td><?php echo $payment_details->account_name; ?></td>
                        </tr>
                        
                        <?php endif; ?>
                        <tr>
                            <th>Aadhar Card</th>
                            <td>
                                <img src="/<?php echo e($teacherProfile->aadhar_card); ?>" class="user-profile-image" style="height:80px;" />
                                <a href="<?php echo e(asset($teacherProfile->aadhar_card)); ?>" class="badge badge-info" download="">Download</a>
                            </td>
                        </tr>
                        <tr>
                            <th>Pan Card</th>
                            <td>
                                <img src="/<?php echo e($teacherProfile->pan_card); ?>" class="user-profile-image" style="height:80px;" />
                            <a href="<?php echo e(asset($teacherProfile->pan_card)); ?>" class="badge badge-info" download="">Download</a></td>
                        </tr>
                        <tr>
                            <th>Photo ID proof</th>
                            <td>
                                <img src="/<?php echo e($teacherProfile->photo_id_proof); ?>" class="user-profile-image" style="height:80px;" />
                                <a href="<?php echo e(asset($teacherProfile->photo_id_proof)); ?>" class="badge badge-info" download="">Download</a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div><!-- Nav tabs -->
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>