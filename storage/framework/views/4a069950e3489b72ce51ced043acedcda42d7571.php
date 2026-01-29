<?php $__env->startComponent('mail::message'); ?>
#Hello <?php echo e(auth()->user()->name); ?>


Congratulations! We are excited to welcome you at VaaGa Academy. Your recent purchase of course is completed. You now have full access to our comprehensive learning materials, and we're confident that you'll find the content engaging and valuable.<br><br>
Order Reference No. <?php echo e($content['reference_no']); ?>

<?php $__currentLoopData = $content['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
#<?php echo e($item['number']); ?>. <?php echo e($item['name']); ?> :<?php echo e('₹'.$item['price']); ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<br>
<?php if($content['gst']): ?>
<?php if($content['gst']>0): ?>
#Total GST(18%) :₹<?php echo e($content['gst']); ?>

<?php endif; ?>
<?php endif; ?>
<?php if($content['discount']): ?>
<?php if($content['discount']>0): ?>
#Total Discount :₹<?php echo e($content['discount']); ?>

<?php endif; ?>
<?php endif; ?>
#Total Amount Paid :₹<?php echo e($content['total']); ?>

<br>

Visit  dashboard for more details.<br>
<a href="<?php echo e(env('APP_URL')); ?>/user/dashboard">Click here</a><br>
<br>
Get ready to embark on an exciting learning journey. Happy studying!<br>
In case you need any assistance or have any questions, please feel free to contact us at info@vaagaacademy.com<br>


<br>


Best regards,<br>
Team VaaGa
<?php echo $__env->renderComponent(); ?>
