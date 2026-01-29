<?php $__env->startComponent('mail::message'); ?>
#Dear <?php echo e($user->name); ?>

<br>
We are excited to inform you that you have been assigned as Tutor for the new batch <strong><?php echo e($batch); ?></strong> of course <strong><?php echo e($course); ?></strong>. We appreciate your commitment to providing quality education and we are confident that your expertise will greatly benefit the students.
<br>
<br>
 <a href="<?php echo e(env('APP_URL')); ?>/user/dashboard">Visit Tutor Dashboard for more details.</a>
<br>
<br>
In case you need any assistance or have any questions, please feel free to contact us at info@vaagaacademy.com
<br>
<br>
Good luck with the upcoming sessions!



Best regards,<br>
Team VaaGa
<?php echo $__env->renderComponent(); ?>
