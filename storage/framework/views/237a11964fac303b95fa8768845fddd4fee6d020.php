<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title','Upload files to batch'.' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>
<style type="text/css">
  form{
    display: inline-block;
  }
</style>
 
    <div class="card">
        <div class="card-header">
            <h3 class="page-title float-left mb-0"><?php echo e($batch->name); ?> Upload file(s)</h3>
          
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
                <?php
         echo Form::open(array('route' => 'admin.myclass.uploadfile','files'=>'true'));
         echo 'Select the file to upload.';
         echo Form::file('file',array('class' => 'form-control' , 'accept' => 'application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,
text/plain, application/pdf, image/*'));
        
      ?>
            </div>

            <div class="col-md-4">
              
                <?php
       echo Form::hidden('bid', $batch->id);
         echo Form::submit('Upload File',array('class' => 'btn btn-primary','style'=>'margin-top: 18px;'));
         echo Form::close();
      ?>
            </div>
            
          </div>

<br>

<hr>
          <div class="table-responsive">
        
                <table id="myTable" class="table table-bordered table-striped dt-select ">
                    <thead>
                    <tr>

                     <th style="text-align:center;"><input type="checkbox" class="mass" id="select-all"/>
                                </th>

                        <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>

                        <th>File Name</th>
                        <th>File type</th>
                        <th>Uploaded at</th>
                      
                            <th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
                       
                    </tr>
                    </thead>

                   <tbody>
                       <?php $count=0; ?>
                          <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                       
                       <?php $count++; ?>
   <tr data-entry-id="1" role="row" class="odd">
      <td class="text-center">
        <input type="checkbox" class="single" name="id[]" value="1">
      </td>
      
      <td><?=$count?></td>
      <td><?php echo e($l->file_name); ?></td>   
      <td><?php echo e($l->mime); ?></td>
      <td><?php echo e($l->created_at); ?></td>
    
      <td>

         <a href="/<?php echo e($l->file_url); ?>" download class="btn btn-xs btn-primary mb-1"><i class="fa fa-download" aria-hidden="true"></i>
</a>
<?php 
 echo Form::open(array('route' => 'admin.myclass.rmfile','files'=>'false')); ?>
        

             <?php
       echo Form::hidden('bid', $l->bid);
       echo Form::hidden('fid', $l->id);
        ?>
       <button type="submit" class="btn btn-xs btn-danger mb-1" > <i class="icon-trash"></i></button>
        <?php
         echo Form::close();
      ?>

      

        
      </td>
   </tr>
   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
                </table>
            </div>

        
           
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>
$('#myTable').DataTable();

    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>