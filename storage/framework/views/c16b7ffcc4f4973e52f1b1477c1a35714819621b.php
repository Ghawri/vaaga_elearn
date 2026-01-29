<?php $__env->startSection('title', __('Feedback').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

<style type="text/css">
    .card.active {
    background: #1c1c1ca6;
    color: #fff;
}
</style>
    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline"><?php echo e($batch->name); ?>  Feedbacks</h3>
            

<div class="float-right">
    <select class="form-control form-select" id="userType" name="type" style="width: 130px;
    display: inline-block;
    margin-left: 20px;">

    <option value="student" <?php if($userType == 'student'): ?> selected <?php endif; ?>>Student</option>
    <option value="teacher" <?php if($userType == 'teacher'): ?> selected <?php endif; ?>>Teacher</option>
    
</select>
                <a href="javascript:void(0)" class="btn btn-success" data-toggle="modal" data-target="#exampleModalCenter">Feedback Email</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">

                <?php if($userType=='student'): ?>

                <?php $__currentLoopData = $sqlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 col-12">
                            <a href="/user/batch/batch-feedback/<?php echo e($id); ?>?type=<?php echo e($userType); ?>&qid=<?php echo e($q->id); ?>" style="text-decoration: none;">
                            <div class="card text-center py-1 <?php if($q->id==request('qid')): ?> active  <?php endif; ?>">
                                <div class="card-body">
                                    <h1 class=""><?php echo e(number_format($q->avg_rating,1)); ?></h1>
                                    <p><?php echo e($q->question); ?>(Avg. Ratings) - #QRF<?php echo e($q->id); ?> </p>
                                </div>
                            </div>
                            </a>
                        </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                


                <?php endif; ?>

                    <?php if($userType=='teacher'): ?>

                <?php $__currentLoopData = $tqlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 col-12">
                            <a href="/user/batch/batch-feedback/<?php echo e($id); ?>?type=<?php echo e($userType); ?>&qid=<?php echo e($q->id); ?>" style="text-decoration: none;">
                            <div class="card text-center py-1 <?php if($q->id==request('qid')): ?> active  <?php endif; ?>">
                                <div class="card-body">
                                    <h1 class=""><?php echo e(number_format($q->avg_rating,1)); ?></h1>
                                    <p><?php echo e($q->question); ?>(Avg. Ratings) - #QRF<?php echo e($q->id); ?></p>
                                </div>
                            </div>
                            </a>
                        </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>




                <?php endif; ?>


                <?php if(count($feedbacks)>0): ?>


<div class="col-12">
                    <div class="table-responsive">
                        
                        <table id="myTable"
                               class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th>Sl.No</th>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Rating</th>
                               
                                <th>Message</th>
                            </tr>
                            </thead>
                           
                            <tbody>

                                <?php $__currentLoopData = $feedbacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$fb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <tr>
                                    
                                    <td><?php echo e($k+1); ?></td>
                                    <td><?php echo e($fb->user->name); ?></td>
                                    <td><?php echo e(date('d M Y', strtotime($fb->created_at))); ?></td>
                                    <td><?php echo e($fb->review); ?></td>
                                    <td><?php echo e($fb->message); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                            </tbody>
                        </table>
                    </div>
                </div>

                <?php endif; ?>


                
            </div>
        </div>
    </div>


<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Feedback Email</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form method="post">
        <?php echo csrf_field(); ?>
      <div class="modal-body">
        <p>When you click on the feedback button, a prompt will appear asking you to provide your feedback. Once you have submitted your feedback, an email will be automatically generated and sent. This email will contain the details of your feedback, such as your comments or suggestions, as well as any relevant information that you provided, such as your contact details. This process ensures that your feedback is received and properly recorded by the recipient, allowing them to review and address your concerns or suggestions effectively. Sending an email after clicking the feedback button helps to streamline the communication process and ensures that your feedback reaches the intended recipient in a timely manner.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Trigger Email</button>
      </div>
</form>

    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>
        $(document).ready(function () {
         
            $('#myTable').DataTable({
               
                iDisplayLength: 10,
                                
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [1, 2, 3, 5]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [1, 2, 3, 5]
                        }
                    },
                    'colvis'
                ],
                

                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                },
                language: {
                    url: "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo e($locale_full_name); ?>.json",
                    buttons: {
                        colvis: '<?php echo e(trans("datatable.colvis")); ?>',
                        pdf: '<?php echo e(trans("datatable.pdf")); ?>',
                        csv: '<?php echo e(trans("datatable.csv")); ?>',
                    }
                }
            });
           

$(document).on("change","#userType",function(){

var type = $(this).val();

window.location.href = "?type="+type;


});
});

    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>