<?php $request = app('Illuminate\Http\Request'); ?>

<?php $__env->startSection('title', 'GST Reports | '.app_name()); ?>


<?php $__env->startSection('content'); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<style type="text/css">
    .card-body h3{
        font-size: 16px;
    }
    .pad0{
            padding: 0px 0px;
    }
</style>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline mb-0">GST Reports</h3>

             <div class="float-right">
               <input type="text" name="daterange" class="form-control" value="<?php echo e($date); ?>" />
            </div>


        </div>
        <div class="card-body">
            
            <div class="row">
                
                <div class="col-md-6 col-12">
                         
                            <div class="card bg-light text-dark text-center py-3">
                                <div class="card-body pad0">

                                    <h1 class=""><?php echo e(number_format($orders->sum('amount') + $subscriptions->sum('amount'),2)); ?></h1>
                                    <h3>Total Invoice Amount</h3>
                                </div>
                            </div>
                            
                        </div>

                         <div class="col-md-6 col-12">
                         
                            <div class="card bg-light text-dark text-center py-3">
                                <div class="card-body pad0">
                                    <h1 class=""><?php echo e(number_format($orders->sum('gst') + $subscriptions->sum('gst'),2)); ?></h1>
                                    <h3>Total GST</h3>
                                </div>
                            </div>
                            
                        </div>
                         

                         


            </div>
            <div class="table-responsive">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                      
                        <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                        <th><?php echo app('translator')->getFromJson('labels.backend.orders.fields.reference_no'); ?></th>
                        <th>Invoice No.</th>
                        <th>Invoice Amount<small>(in <?php echo e($appCurrency['symbol']); ?>)</small></th>
                        <th>GST Amount<small>(in <?php echo e($appCurrency['symbol']); ?>)</small></th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $orders->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <tr>
                            <td></td>
                            <td><?php echo e($order->reference_no); ?></td>
                            <td><a href="/user/orders/<?php echo e($order->id); ?>"><?php echo e($order->id); ?></a></td>
                            <td><?php echo e($order->amount); ?></td>
                            <td><?php echo e(number_format($order->gst,2)); ?></td>
                            <td><?php echo e(date('d M Y',strtotime($order->created_at))); ?></td>
                        </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                          <?php $__currentLoopData = $subscriptions->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <tr>
                            <td></td>
                            <td><?php echo e($order->reference_no); ?></td>
                            <td><a href="/user/subscription-reports-details/<?php echo e($order->order_id); ?>"><?php echo e($order->order_id); ?>-<?php echo e($order->id); ?></a></td>
                            <td><?php echo e($order->amount); ?></td>
                            <td><?php echo e(number_format($order->gst,2)); ?></td>
                            <td><?php echo e(date('d M Y',strtotime($order->created_at))); ?></td>
                        </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>

      
        $(document).ready(function () {
         $('input[name="daterange"]').daterangepicker({},function(start, end, label) {
            window.location.href="?start="+start.format('YYYY-MM-DD')+"&end="+end.format('YYYY-MM-DD')
    // console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
  });

         $("#myTable").DataTable();
        });

    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>