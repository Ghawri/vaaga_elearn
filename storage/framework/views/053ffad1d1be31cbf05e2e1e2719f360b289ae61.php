<?php $__env->startSection('title'); ?>
<title>  Thank You | <?php echo e(env('APP_NAME')); ?></title>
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

  <section class="section  border-bottom mt-8"  style=" background: #f6f9fc;;">

    <div class="container">

      <div class="row justify-content-center pb-8">

        <div class="col-lg-8 col-xl-7 text-center">
          <img src="/verified.png" >

          <h2 class="h1 mb-3">Course Purchase Successful</h2>

          <p class="lead">Thank you for choosing VaaGa Academy. Kindly visit dashboard to view your all purchased courses.</p>

          <a class="btn btn-primary flex-shrink-0" href="/user/dashboard"> Visit Dashboard</a>


        </div>
      </div>
    </div>
  </section>



</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>