<?php $__env->startSection('title'); ?>
<title> Payment | <?php echo e(env('APP_NAME')); ?></title>
@
<?php $__env->startSection('page_css'); ?>
<style type="text/css">
  .card-body {
    padding: 8px 0px 6px 0px !important;
}
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<main>
  

   <section class="section">
      <div class="container">
        <div class="row">
          <div class="col-lg-2 my-3">
          </div>
          <div class="col-lg-8 my-3">
            <div class="row">
              
              <div class="col-sm-12 col-lg-12">
                  <div class="card hover-scale overflow-hidden hover-top">
                    <div class="card-body text-center">
                      <div class="py-4">
                        <img src="<?php echo e(asset('newassets/img/no-data-found.png')); ?>">
                      </div>
                      <?php if(request('failed')): ?>
                        <h4 class="h4 pb-4 text-danger">Payment Failed....</h2>
                          <?php else: ?>
                              <h4 class="h4 pb-4 ">Waiting for payment......</h2>
                          <?php endif; ?>

                          <!--<button id="buttonPay" name="button" data-placement="left" title="Continue Payment" class="btn btn-success btn-card btn-sm "><?php if(request('failed')): ?> Retry Now <?php else: ?>  Continue Payment <?php endif; ?></button>-->


                    </div>
                  </div>
                </div>

         
              

            </div>
          </div>
         
        </div>
      </div>
    </section>
</main>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('page_js'); ?>
		<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script type="text/javascript">
 


var options = {
    "key": "<?php echo e(env('RZP_KEY')); ?>", // Enter the Key ID generated from the Dashboard
    
    "name": "VAAGA ACADMEY",
    "description": "Course Payment",
    "image": "https://vaagaacademy.com/newassets/img/logo.webp",
    "order_id": "<?php echo e($order->order_id); ?>", //This is a sample Order ID. Pass the `id` obtained in the response of Step 1
    "callback_url": "https://vaagaacademy.com/pay-confirm/<?php echo e($order->reference_no); ?>/<?php echo e(strtoupper($payfor)); ?>",
    "prefill": {
        "name": "<?php echo e(Auth::user()->first_name); ?> <?php echo e(Auth::user()->last_name); ?>",
        "email": "<?php echo e(Auth::user()->email); ?>",
        "contact": "<?php echo e(Auth::user()->phone); ?>"
    },
    
    "theme": {
        "color": "#febc5a"
    }
};
var rzp1 = new Razorpay(options);

    rzp1.open();
    e.preventDefault();

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>