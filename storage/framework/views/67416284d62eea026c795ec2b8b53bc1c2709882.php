<?php
use App\Models\Batch;
?>


<?php $__env->startSection('title', __('Notifications').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Notifications</h3>
            <div class="float-right mb-2">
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
                                
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                         

                            <tbody>
   <?php $count=0 ?>
                               <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $count++ ?>
                            <tr>
                                <td><?php echo e($count); ?></td>
                                <?php if($item->notification): ?>
                                <td><?php echo e($item->notification->title); ?></td>
                                <td><?php echo e(date("d M Y",strtotime($item->created_at))); ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm viewm" data-title="<?php echo e($item->notification->title); ?>" data-msg="<?php echo e($item->notification->message); ?>" href="javascript:void(0)">View</a>
                                   
                                    
                                </td>
                                <?php else: ?>
<td><?php echo e($item->title); ?></td>
                                <td><?php echo e(date("d M Y",strtotime($item->created_at))); ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm viewm" data-title="<?php echo e($item->title); ?>" data-msg="<?php echo e($item->message); ?>" href="javascript:void(0)">View</a>
                                   
                                    
                                </td>
                                <?php endif; ?>
                                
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