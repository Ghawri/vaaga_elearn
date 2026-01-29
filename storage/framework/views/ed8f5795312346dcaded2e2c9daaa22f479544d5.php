

  <header class="main-header main-header-01 bg-white headroom navbar-light fixed-top">
 
        <nav class="navbar navbar-expand-lg navbar-default">
          <div class="container">
            <!-- Logo -->
            <a class="navbar-brand header-navbar-brand" href="<?php echo e(url('/')); ?>" style="display: contents;">
              <img class="logo-dark logo-mob-sub-header" src="<?php echo e(asset('newassets/img/logo.webp')); ?>" width="188" height="61" title="" alt="VaaGa Academy">
              <img class="logo-light logo-mob-sub-header" src="<?php echo e(asset('newassets/img/logo.webp')); ?>" width="188" height="61" title="" alt="VaaGa Academy">
            </a>
            <!-- Logo -->
           
           <?php echo $__env->make('frontend.include.menu', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>

          </div>
        </nav>
      </header>