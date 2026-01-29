
<?php $__env->startSection('title'); ?>
Teams - <?php echo e(env('APP_NAME')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
   <div class="card-header">
      <h3 class="page-title d-inline">Teams</h3>
      <div class="float-right">
         <a href="<?php echo e(route('admin.team.create')); ?>" class="btn btn-success">Add new</a>
      </div>
   </div>
   <div class="card-body">
      <div class="table-responsive">
         <table id="myTable"
            class="table table-bordered table-striped">
            <thead>
               <tr>
                  <th>Sr No</th>
                  <th>Name</th>
                  <th>Designation</th>
                  <th>Image</th>
                  <th>Action &nbsp;</th>
               </tr>
            </thead>
            <tbody>
                <?php $count=0; ?>
                <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $count++ ?>
                 <tr>
                    <td><?php echo e($count); ?></td>
                    <td>
                        <?php echo e($team->name); ?>

                    </td>
                    <td><?php echo e($team->designation); ?></td>
                    <td><img src="/<?php echo e($team->image); ?>" style="height:50px"></td>
                    <td>
                        <a href="<?php echo e(route('admin.team.edit',['id'=>$team->id])); ?>" class="btn btn-xs btn-info mb-1"><i class="icon-pencil"></i></a>
                        
                        <a href="?del=<?php echo e($team->id); ?>" onclick="return confirm('DO you want to delete?')" title="Delete <?php echo e($team->name); ?>" class="btn btn-xs btn-danger text-white mb-1" style="cursor:pointer;" "> <i class="fa fa-trash"></i> </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
         </table>
      </div>
      
      
          <div class="d-flex justify-content-end">
    <?php echo e($teams->links()); ?>

</div>
   </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>