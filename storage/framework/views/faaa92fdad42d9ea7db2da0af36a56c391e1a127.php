<?php $__env->startSection('title'); ?>
<title>Invoices | <?php echo e(env('APP_NAME')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <?php echo $__env->make("frontend.include.user-menu", \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>
        <div class="col-lg-8 col-xl-9">
          <div class="profile-content-area my-6 card card-body">
            <div class="border-bottom mb-6 pb-6">
              <h3 class="mb-2">Invoices</h3>
              <h6 class="text-body fw-500 mb-3"></h6>
                <div>
                    <table class="table table-nowrap mb-0">
<thead>
<tr>
 <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
 <th><?php echo app('translator')->getFromJson('labels.backend.invoices.fields.order_date'); ?></th>
 <th><?php echo app('translator')->getFromJson('labels.backend.invoices.fields.amount'); ?></th>
  <?php if( request('show_deleted') == 1 ): ?>
 <th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
  <?php else: ?>
<th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
  <?php endif; ?>
  </tr>
</thead>
<tbody>
   <?php $keyx=0 ?>
   <?php $__currentLoopData = $subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
 <?php $keyx++ ?>
<tr>
<td><?php echo e($keyx); ?></td>
<td><?php echo e($item->updated_at->format('d M, Y | h:i A')); ?></td>
<td><?php echo e($appCurrency['symbol'].' '.$item->amount); ?> </td>
<td>
  <a class="btn btn-danger btn-sm" href="/user/student-view-invoice/<?php echo e($item->order_id); ?>/show/<?php echo e($item->id); ?>" target="_blank"><?php echo app('translator')->getFromJson('labels.backend.invoices.fields.view'); ?></a>
  
  <a class="btn btn-success btn-sm" href="/user/student-view-invoice/<?php echo e($item->order_id); ?>/download/<?php echo e($item->id); ?>" target="_blank"><?php echo app('translator')->getFromJson('labels.backend.invoices.fields.download'); ?></a>
 
</td>
</tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

 <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
 <?php $keyx++ ?>
<tr>
<td><?php echo e($keyx); ?></td>
<td><?php echo e($item->updated_at->format('d M, Y | h:i A')); ?></td>
<td><?php echo e($appCurrency['symbol'].' '.$item->amount); ?> </td>
<td>
  <a class="btn btn-danger btn-sm" href="/user/student-view-invoice/<?php echo e($item->id); ?>/show" target="_blank"><?php echo app('translator')->getFromJson('labels.backend.invoices.fields.view'); ?></a>
  
  <a class="btn btn-success btn-sm" href="/user/student-view-invoice/<?php echo e($item->id); ?>/download" target="_blank"><?php echo app('translator')->getFromJson('labels.backend.invoices.fields.download'); ?></a>
 
</td>
</tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</tbody>
</table>
                </div>
            </div>
          
           
           
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Section -->
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>