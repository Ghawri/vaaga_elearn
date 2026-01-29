<?php $__env->startSection('title', __('Tutor Attendance').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Tutor Attendance</h3>
             <?php if(auth()->user()->hasRole('administrator')): ?>
            <div class="float-right" style="width: 70%;">
                <div class="row">
                    <div class="col-4">
                         <select class="form-control select2" name="tid" id="tid">
                    <option value="">Select Specific Tutor</option>
                    <?php $__currentLoopData = $tutors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>" <?php if(request('tid')==$t->id): ?> selected <?php endif; ?> ><?php echo e($t->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select> 
                    </div>
                    <?php if(request('tid')!=null && request('tid')!=''): ?>
                     <div class="col-4">
                         <select class="form-control select2" name="bid" id="bid">
                    <option value="">Select Batch</option>
                    <?php $__currentLoopData = $batches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>"  <?php if(request('bid')==$t->id): ?> selected <?php endif; ?>><?php echo e($t->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select> 
                    </div>


 <div class="col-4">
<input type="text" name="dates" class="form-control" value="<?php echo e(date('m/d/Y',strtotime($from))); ?> -  <?php echo e(date('m/d/Y',strtotime($to))); ?>" >

 </div>



                    <?php endif; ?>
                </div>
               

            </div>
            <?php endif; ?>

        </div>
        <div class="card-body">
               <?php if(auth()->user()->hasRole('administrator')): ?>
               <div class="row">
               <div class="col-md-4 col-12">
                        
                            <div class="card text-white bg-light text-dark text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($tnx); ?></h1>
                                    <h3>Total Mins. Taught</h3>
                                </div>
                            </div>
                           
                        </div>

                           <div class="col-md-4 col-12">
                        
                            <div class="card text-white bg-light text-dark text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e(floor($tnx/60)); ?></h1>
                                    <h3>Total Hrs. Taught</h3>
                                </div>
                            </div>
                           
                        </div>

                        </div>
               <?php endif; ?>
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        
                        <table id="myTable"
                               class="table table-bordered table-striped">
                            <thead>
                            <tr>

                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.categories.fields.name'); ?></th>
                                <th>Minutes</th>
                                <th>Batch</th>
                                <th>Date</th>
                            </tr>
                            </thead>
                            <?php
                            $sl = 1;
                            ?>
                                <?php $__currentLoopData = $teacher_attendance_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($sl++); ?></td>
                                    <td><?php echo e($teacher->teacher->name); ?></td>
                                    <td><?php echo e($teacher->hours); ?> Mins.</td>
                                    <td><?php echo e($teacher->batch->name); ?></td>
                                    <td><?php echo e($teacher->date); ?></td>
                                    
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        $(document).ready(function () {

            $(document).on("change","#tid",function(){
                var tid = $(this).val();
                window.location.href = "?tid="+tid;
            })

            $(document).on("change","#bid",function(){
                var bid = $(this).val();
                var tid = $("#tid").val();
                window.location.href = "?tid="+tid+"&bid="+bid;
            })
         
            // $('#myTable').DataTable();
            $('#myTable').DataTable({
                 dom: 'Bfrtip',
                processing: false,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: false,
                
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [1, 2, 3,4,]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [1, 2, 3,4,]
                        }
                    },
                    'colvis'
                ],
                

                // createdRow: function (row, data, dataIndex) {
                //     $(row).attr('data-entry-id', data.id);
                // },
                language: {
                    url: "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo e($locale_full_name); ?>.json",
                    buttons: {
                        colvis: '<?php echo e(trans("datatable.colvis")); ?>',
                        pdf: '<?php echo e(trans("datatable.pdf")); ?>',
                        csv: '<?php echo e(trans("datatable.csv")); ?>',
                    }
                }
            });
           


            $(document).on('click', '.delete_warning', function () {
                const link = $(this);
                const cancel = (link.attr('data-trans-button-cancel')) ? link.attr('data-trans-button-cancel') : 'Cancel';

                const title = (link.attr('data-trans-title')) ? link.attr('data-trans-title') : "<?php echo e(trans('labels.backend.categories.not_allowed')); ?>";

                swal({
                    title: title,
                    icon: 'error',
                    showCancelButton: true,
                    cancelButtonText: cancel,
                    type: 'info'
                })
            });


        });

        $('input[name="dates"]').daterangepicker({
    opens: 'left'
  }, function(start, end, label) {

                    var bid = $("#bid").val();
                var tid = $("#tid").val();
                window.location.href = "?tid="+tid+"&bid="+bid+"&from="+start.format('YYYY-MM-DD')+"&to="+end.format('YYYY-MM-DD');
    console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
  });


    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>