<?php $__env->startComponent('mail::message'); ?>
#Hello <?php echo e($request->name); ?>


Thank you for booking a demo with us. We appreciate your interest in our courses. Our team will reach out to you shortly to schedule the demo.<br>

<?php if($request->password): ?>
#Please use the below credentials to login:<br>

User Id:  <?php echo e($request->email); ?><br>
Password :  <?php echo e($request->password); ?><br>
<?php else: ?>

#Please use the credentials sent you before via email.
<?php endif; ?>

<a href="<?php echo e(env('APP_URL')); ?>/user/dashboard">Click here to login </a>
<br>
<br>
In case of any query, please feel free to reach out to us at info@vaagaacademy.com<br>


Best regards,<br>
Team VaaGa

<?php echo $__env->renderComponent(); ?>
