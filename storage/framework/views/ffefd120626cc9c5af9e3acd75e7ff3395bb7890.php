<?php 
use App\Models\Course;
?>


<?php $__env->startSection('title', __('Student Orders').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline"><?php echo e($user->name); ?>  Orders</h3>
            
<div class="float-right mb-2">
   <a href="/user/students" class="btn btn-sm btn-success">Students</a>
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
                                <th>Reference No.</th>
                                <th>Invoice No.</th>
                                <th>Items</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Order Date</th>
                                <th>Action</th>
                            </tr>
                            </thead>


                        

                            <tbody>

                                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    
                                    <td><?php echo e($k+1); ?></td>
                                    <td><?php echo e($o->reference_no); ?></td>
                                    <td><?php echo e($o->id); ?></td>
                                    <td>
                                        
<?php 

 $items = "";
                foreach ($o->items as $key => $item) {
                    if($item->item != null){
                        $key++;
                         $crs = new Course();
                      
                        $items .= $key . '. ' . $crs->getCouseNameWithCat($item->item->id) . "<br>";
                    }

                }

echo $items;
?>


                                    </td>
                                    <td><?php echo e($o->amount); ?></td>
                                    <td>
                                        <?php 
$payment_status='';
 if ($o->status == 0) {
                    $payment_status = trans('labels.backend.orders.fields.payment_status.pending');
                } elseif ($o->status == 1) {
                    $payment_status = trans('labels.backend.orders.fields.payment_status.completed');
                } else {
                    $payment_status = trans('labels.backend.orders.fields.payment_status.failed');
                }
                echo $payment_status;
                                        ?>
                                    </td>
                                    <td><?php echo e($o->updated_at->format('d M, Y | h:i A')); ?></td>
                                    <td>
                                        
<?php 

 $view = "";

                $view = view('backend.datatable.action-view')
                    ->with(['route' => route('admin.orders.show', ['order' => $o->id])])->render();

                if ($o->status == 0) {
                    $complete_order = view('backend.datatable.action-complete-order')
                        ->with(['route' => route('admin.orders.complete', ['order' => $o->id])])
                        ->render();
                    $view .= $complete_order;
                }

                if ($o->status == 0) {
                    $delete = view('backend.datatable.action-delete')
                    ->with(['route' => route('admin.orders.destroy', ['order' => $o->id])])
                    ->render();

                    $view .= $delete;
                }

                echo $view;
?>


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

<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>

        $(document).ready(function () {

    
           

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