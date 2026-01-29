<p><?php echo app('translator')->getFromJson('strings.emails.contact.email_body_title'); ?></p>

<p><strong><?php echo app('translator')->getFromJson('validation.attributes.frontend.name'); ?>:</strong> <?php echo e($name); ?></p>
<p><strong><?php echo app('translator')->getFromJson('validation.attributes.frontend.email'); ?>:</strong> <?php echo e($email); ?></p>
<p><strong><?php echo app('translator')->getFromJson('validation.attributes.frontend.phone'); ?>:</strong>  <?php echo e(($phone == "") ? "N/A" : $phone); ?></p>
<p><strong><?php echo app('translator')->getFromJson('validation.attributes.frontend.message'); ?>:</strong> <?php echo e($message); ?></p>
