<?php
use App\Models\Batch;
?>


<?php $__env->startSection('title', __('Notification History').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Notification History</h3>
            <div class="float-right mb-2">
   <a href="<?php echo e(route('admin.create_notification')); ?>" class="btn btn-sm btn-primary">Create Notification</a>
</div>

        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">




                        <table id="myTable"
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>

                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                              
                                <th>Title</th>
                                <th>Batch Type</th>
                                <th>Batch</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                         

                            <tbody>

                                <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($k+1); ?></td>
                                    <td><?php echo e($t->title); ?></td>
                                    <td><?php echo e(ucwords($t->batch_type)); ?></td>
                                    <td>
                                        <?php if($t->batch_type=='selected'): ?>
                                            <?php if($t->batch_list): ?>
                                        <?php 

                                        $tbl = json_decode($t->batch_list,true);
                                        foreach($tbl as $b){
                                            $batch = Batch::find($b);
                                            if($batch){
                                                echo $batch->name.", ";
                                            }

                                        }
                                        ?>

                                        <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e(date('d M Y',strtotime($t->created_at))); ?></td>
                                    <td>
                                        <a href="javascript:void(0)" data-title="<?php echo e($t->title); ?>" data-msg="<?php echo e($t->message); ?>"  class="btn btn-sm btn-primary viewm mb-2">View</a>
                                  
                                        <form method="post" action="<?php echo e(route('admin.delete_notification')); ?>" onsubmit="return confirm('Do you want to delete this notification? You will not able to recover after delete.')">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="nid" value="<?php echo e($t->id); ?>">
                                                    <input type="submit" name="submit" value="Delete"  class="btn btn-sm btn-danger mb-2">

                                        </form>
                                       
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


<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      
      </div>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>

        $(document).ready(function () {

          $(document).on("change","#studentType",function(){

var type = $(this).val();

window.location.href = "?type="+type;


});

          $(document).on("click",".viewm",function(){
            $(".modal-title").html($(this).data("title"));
            $(".modal-body").html($(this).data("msg"));
            $("#exampleModalCenter").modal('show');

          })
           

            $('#myTable').DataTable({
                processing: false,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: false,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: ':visible',
                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: ':visible',
                        }
                    },
                    'colvis'
                ],
                language:{
                    url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo e($locale_full_name); ?>.json",
                    buttons :{
                        colvis : '<?php echo e(trans("datatable.colvis")); ?>',
                        pdf : '<?php echo e(trans("datatable.pdf")); ?>',
                        csv : '<?php echo e(trans("datatable.csv")); ?>',
                    }
                }
            });

        });

    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>