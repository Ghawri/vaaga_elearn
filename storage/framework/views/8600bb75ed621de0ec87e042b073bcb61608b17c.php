
<?php $__env->startSection('title'); ?>
Categories - <?php echo e(env('APP_NAME')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
   <div class="card-header">
      <h3 class="page-title d-inline">Categories</h3>
      <div class="float-right">
         <a href="<?php echo e(route('admin.note.category.create')); ?>" class="btn btn-success">Add new</a>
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
                  <th>Slug</th>
                  <th>Image</th>
                  <th>Status</th>
                  <th>Action </th>
               </tr>
            </thead>
            <tbody>
                 <?php $count=0; ?>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $count++ ?>
                 <tr>
                    <td><?php echo e($count); ?></td>
                    <td><?php echo e($category->name); ?> </td>
                    <td><?php echo e($category->slug); ?> </td>
                    <td><img src="/<?php echo e($category->image); ?>" style="height:50px"></td>
                    <td>
                        <?php if($category->status == '0'): ?>
                        Pending
                        <?php else: ?>
                        Active
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('admin.note.category.edit',['id'=>$category->id])); ?>" class="btn btn-xs btn-info mb-1"><i class="icon-pencil"></i></a>
                        
                        <a href="?del=<?php echo e($category->id); ?>" onclick="return confirm('Do you want to delete?')" title="Delete " class="btn btn-xs btn-danger text-white mb-1" style="cursor:pointer;" "> <i class="fa fa-trash"></i> </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
         </table>
      </div>
      
      
          <div class="d-flex justify-content-end">
    <?php echo e($categories->links()); ?>

</div>
   </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>