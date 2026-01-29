<?php $__env->startComponent('mail::message'); ?>
#Hi Admin,
<br>
You have received the feedback from <?php echo e($user->name); ?>.
<br>
<br>



<br>

Visit  dashboard for more details.<br>
<a href="<?php echo e(env('APP_URL')); ?>/user/dashboard">Click here</a><br>



<br>


Best regards,<br>
Team VaaGa
<?php echo $__env->renderComponent(); ?>
