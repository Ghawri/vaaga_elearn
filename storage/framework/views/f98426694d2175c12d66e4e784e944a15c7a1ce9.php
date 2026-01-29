<?php $__env->startComponent('mail::message'); ?>
#Dear <?php echo e($user->first_name); ?>


We are excited to inform you that your demo has been scheduled. Kindly check below the demo details:<br><br>

#Date & Time: <?php echo e($demo->demo_date_time); ?><br>
#Tutor's name: <?php echo e($teacher->first_name); ?> <?php echo e($teacher->last_name); ?><br>
#Course: <?php echo e($course); ?><br>
<br><br>
Kindly login to your dashboard to get demo joining link or you can click the below link <a href="<?php echo e(env('APP_URL')); ?>/user/dashboard">Login Now</a>.<br>

You can reach out to us anytime in case of any query at info@vaagaacademy.com



<br>


Best regards,<br>
Team VaaGaAcademy
<?php echo $__env->renderComponent(); ?>
