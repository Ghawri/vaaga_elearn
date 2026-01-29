<?php $__env->startSection('title'); ?>
<title><?php echo e($find_parent_category->meta_title); ?>| <?php echo e(env('APP_NAME')); ?></title>

<meta name="description" content="<?php echo e($find_parent_category->meta_description); ?>">
<meta name="keywords" content="<?php echo e($find_parent_category->meta_keyword); ?>">

<meta property="og:locale" content="en_US" /> 
    <meta property="og:type" content="article" />
    <meta property="og:title" content="Boards| <?php echo e(env('APP_NAME')); ?>" />
    <meta property="og:description" content="<?php echo e($find_parent_category->meta_description); ?>" />
    <meta property="og:url" content="<?php echo e(URL::to('/')); ?>/category/<?php echo e($find_parent_category->slug); ?>" />
    <meta property="og:site_name" content="VaaGa Academy | Online Learning Platforms For School Students" />
    <meta property="article:published_time" content="<?php echo e(date('Y-m-d H:i:s',strtotime('-7 days',time()))); ?>" />
    <meta property="article:modified_time" content="<?php echo e(date('Y-m-d H:i:s',strtotime('-7 days',time()))); ?>" />
    <meta property="og:image" content="https://www.vaagaacademy.com/newassets/img/logo.webp" />
   
   <meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="<?php echo e(env('TWITTER_HANDLE')); ?>" />
<meta name="twitter:title" content="Boards| <?php echo e(env('APP_NAME')); ?>" />
<meta name="twitter:description" content="<?php echo e($find_parent_category->meta_description); ?>" /> 
<meta name="twitter:image" content="https://www.vaagaacademy.com/newassets/img/logo.webp" />
<link rel="canonical" href="<?php echo e(URL::to('/')); ?>/category/<?php echo e($find_parent_category->slug); ?>">


<?php $__env->stopSection(); ?>
<?php $__env->startSection('page_css'); ?>
<style type="text/css">
  .card-body {
    padding: 8px 0px 6px 0px !important;
}
@media    only screen and (max-width: 600px) {
        .mtp-20{
  margin-top: 20px !important;
}
}
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<main>
   <!-- Page Title --><!-- Home Banner -->
   <section class="bg-primary effect-section page-heading-pad mtp-20 m-0" style="background-image: url(<?php echo e(asset('newassets/img/bg/bg-page-header.jpeg')); ?>); background-size: cover;background-position: center;background-position-y: top;">
      <div class="mask bg-0000_ opacity-8"></div>
      <div class="container position-relative">
         <div class="row">
            <div class="col-lg-8">
               <h1 class="text-white h1"><?php echo e($find_parent_category->name); ?></h1>
               <ol class="breadcrumb breadcrumb-light">
                <li class="breadcrumb-item"><a href="/">Home</a></li> 
                <li class="breadcrumb-item active"><?php echo e($find_parent_category->name); ?></li>
              </ol>
            </div>
         </div>
      </div>
   </section>

   <section class="section">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 my-3">
            <div class="row">
           
               <?php if($boards->count() > 0): ?>
               <?php $__currentLoopData = $boards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $board): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

              <div class="col-sm-4 col-lg-4 mb-sm-3 pb-3">
                  <div class="card hover-scale overflow-hidden hover-top">
                    <div class="position-relative hover-scale-in text-center py-3" style="padding-top: 0px !important;">
                      <a href="<?php echo e(route('academic',['slug' =>$board->slug,'cat' =>$find_parent_category->slug])); ?>">
                        <img class="card-img-top" src="<?php echo e(asset('storage/uploads/'.$board->board_image)); ?>" onerror='this.src="/newassets/img/logo.png"' style="    width: 100%;
    height: 110px;" title="<?php echo e($board->name); ?>" alt="<?php echo e($board->name); ?>">
                      </a>
                    </div>
                    <div class="card-body text-center">
                      <h3 class="h3">
                        <a class="text-reset stretched-link" href="<?php echo e(route('academic',['slug' =>$board->slug,'cat' =>$find_parent_category->slug])); ?>"><?php echo e($board->name); ?></a>
                      </h3>
                    </div>
                  </div>
                </div>

              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
              <?php else: ?>

              <div class="col-sm-12 col-lg-12">
                  <div class="card hover-scale overflow-hidden hover-top">
                    <div class="card-body text-center">
                      <div class="py-4">
                        <img src="<?php echo e(asset('newassets/img/no-data-found.png')); ?>">
                      </div>
                        <h4 class="h4 pb-4 ">No Course Found</h2>
                    </div>
                  </div>
                </div>

              <?php endif; ?>
                

            </div>
          </div>
          <div class="col-lg-4 my-3">
            <div class="card">
              <div class="card-header bg-transparent p-3">
                <span class="h5 m-0">Categories</span>
              </div>
             <div class="list-group list-group-flush">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $catego): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('category',['slug'=>$catego->slug])); ?>" class="list-group-item list-group-item-action d-flex justify-content-between py-3">
                  <div>
                    <span><?php echo e($catego->name); ?></span>
                  </div>
                  <div>
                    <i class="bi bi-chevron-right"></i>
                  </div>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div> 
            </div>
          </div>
          <div class="col-lg-12 my-3">
             <div class="card card-body" style="padding: 20px 20px 20px 20px !important;">
                <h5><?php echo e($find_parent_category->name); ?></h5>
                <p><?php echo $find_parent_category->description; ?></p>
             </div>
          </div>
        </div>
      </div>
    </section>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>