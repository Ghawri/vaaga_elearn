<?php
use App\Models\Category;
use App\Models\Board;
use App\Models\Coupon;
?>

<?php $__env->startSection('title'); ?>
<title><?php echo e($find_parent_category->meta_title); ?>| <?php echo e(env('APP_NAME')); ?></title>
<meta name="description" content="<?php echo e($find_parent_category->meta_description); ?>">
<meta name="keywords" content="<?php echo e($find_parent_category->meta_keyword); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page_css'); ?>
<style type="text/css">
  .card-body {
    padding: 8px 0px 6px 0px !important;
}
.dot {
    display: inline-block;
    height: 9px;
    width: 8px;
    background: #0000009e;
    border-radius: 50%;
    margin: 0px 3px;
}
  .card-bodyx {
    padding: 8px 0px 5px 10px !important;
}
.card-footer {
    padding: 10px 10px;
}
.course-hours {
/*    float: left;*/
    font-size: 12px;
}
.course-fees {
    /* display: inline-block; */
    float: right;
    text-align: center;
        width: 50%;
}
span.old_price {
    text-decoration: line-through;
    font-size: 12px;
}
.price_type {
    font-size: 12px;
    font-weight: 500;
    color: #FF9800;
    line-height: 1;
    margin-bottom: 6px;
}
span.price {
    color: #15db95;
    font-weight: 700;
/*    display: block;*/
/*    margin-top: -11px;*/
font-size: 13px;
}
@media    only screen and (max-width: 600px) {
        .mtp-43{
  margin-top: 43px !important;
}
}
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php
$catx = Category::find($find_parent_category->parent);

?>
<main>
   <!-- Page Title --><!-- Home Banner -->
   <section class="bg-primary effect-section page-heading-pad mtp-43" style="background-image: url(<?php echo e(asset('newassets/img/bg/bg-page-header.jpeg')); ?>); background-size: cover;background-position: center;background-position-y: top;">
   
      <div class="mask bg-0000_ opacity-8"></div>
      <div class="container position-relative">
         <div class="row">
            <div class="col-lg-8">
               <h1 class="text-white h1"><?php echo e($find_parent_category->name); ?></h1>
               <ol class="breadcrumb breadcrumb-light">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <?php if($catx): ?>
                 <li class="breadcrumb-item"><a href="/category/<?php echo e($catx->slug); ?>"><?php echo e($catx->name); ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active"><?php echo e($find_parent_category->name); ?></li>
              </ol>
            </div>
         </div>
      </div>
   </section>




   <section class="section">  
      <div class="container">
        <div class="row">
          <div class="col-lg-9 my-3">
            <div class="row">
                 <div class="col-lg-12 my-3">
             <div class="card card-body" style="padding: 20px 20px 20px 20px !important;">
                <h5><?php echo e($find_parent_category->name); ?></h5>
                <p><?php echo $find_parent_category->description; ?></p>
             </div>
          </div>
               <?php if($categories_list->count() > 0 || count($courses)>0): ?>
              <?php $__currentLoopData = $categories_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

              <div class="col-sm-6 col-lg-4 mb-sm-3 pb-3">
                  <div class="card hover-scale overflow-hidden hover-top ">
                    <div class="position-relative hover-scale-in text-center py-3" style="padding-top: 0px !important;">
                      <a href="<?php echo e(route('category',['slug' =>$cat->slug])); ?>">
                        <img class="card-img-top" src="<?php echo e(asset('storage/uploads/'.$cat->course_image)); ?>" onerror='this.src="/newassets/img/logo.png"' style="    width: 100%;
    height: 110px;" title="<?php echo e($cat->name); ?>" alt="<?php echo e($cat->name); ?>">
                      </a>
                     
                    </div>
                    <div class="card-body card-bodyx text-center">
                      <h3 class="h3">
                        <a class="text-reset stretched-link" href="<?php echo e(route('category',['slug' =>$cat->slug])); ?>"><?php echo e($cat->name); ?></a>
                      </h3>
                    </div> 
                  </div>
                </div> 
            
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
               <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
 <div class="col-lg-4 wow fadeInUp" data-wow-duration="0.5s" data-wow-delay="0.1s">
                <div class="card hover-scale overflow-hidden hover-top">
                  <div class="position-relative hover-scale-in">
                    <a href="<?php echo e(route('courses.show', [$course->slug])); ?>">
                      <img class="card-img-top img-live-class" src="<?php echo e(asset('storage/uploads/'.$course->course_image)); ?>" onerror="this.src='/newassets/img/logo.png'" title="<?php echo e($course->title); ?>" alt="<?php echo e($course->title); ?>">
                    </a>
                   
                  </div>
                   <div class="card-body card-bodyx  p-3">

                    <?php

                    $cp = Coupon::find($course->coupon_id);
                    ?>
                    
                    <h5 class="m-0">
                        <?php if($cp): ?>
                      <a class="text-dark stretched-link" href="<?php echo e(route('courses.show', [$course->slug])); ?>?coupon=<?php echo e($cp->code); ?>"><?php echo e($course->title); ?></a>
                      <?php else: ?>
 <a class="text-dark stretched-link" href="<?php echo e(route('courses.show', [$course->slug])); ?>"><?php echo e($course->title); ?></a>

                      <?php endif; ?>
                    </h5>
                    
                   <div class="course-hours"><i class="bi-people-fill"></i> 

                        <?php $bd = Board::find($course->board_id); ?>

                       
                        <?php if($bd): ?>
                        <?php echo e($bd->name); ?> <div class="dot"></div> 
                        <?php endif; ?>  
                        <?php if($catx): ?>
                        <?php echo e($catx->name); ?> <div class="dot"></div>
                        <?php endif; ?>
                        <?php echo e($course->category->name); ?></div>
                            <?php if($course->duration_text): ?>
 <div class="course-hours d-block"><i class="bi-clock"></i> 

                     

                       
                       <?php echo e($course->duration_text); ?></div>
                       <?php endif; ?>
                   
                  </div>
                     <!-- @ if(Auth::user())
                  @ if(Auth::user()->hasRole('student')) -->
                     <?php if(1): ?>
                  <?php if(1): ?>
                  <div class="card-footer" style="display: flex;
    align-items: center;">
                   

                         <?php

                            $cop = new Coupon;
                            $price = $cop->applyCoupon($course->coupon_id,$course->price); 
                            $monthly_price = $cop->applyCoupon($course->coupon_id_monthly_price,$course->monthly_price); 
                         ?>

                         <?php if($course->monthly_price): ?>

                            <?php if($monthly_price<$course->monthly_price): ?>
                                <div class="course-fees" style="    text-align: left;">
 <span class="old_price">₹<?php echo e($course->monthly_price); ?></span>
<span class="price">₹<?php echo e($monthly_price); ?></span>
  <div class="price_type">Subscription</div>
</div>
                            <?php else: ?>
                            <div class="course-fees" style="    text-align: left;">
<span class="price">₹<?php echo e($course->monthly_price); ?></span>
  <div class="price_type">Subscription</div>
</div>
                            <?php endif; ?>
                          
                         <?php endif; ?>

                          <?php if($course->price): ?>

                            <?php if($price<$course->price): ?>
                            <?php if($course->monthly_price): ?> 
                                <div class="course-fees" style="    text-align: right;">
                                  <?php else: ?>
 <div class="course-fees" style="    text-align: left;">
                                  <?php endif; ?>
 <span class="old_price">₹<?php echo e($course->price); ?></span>
<span class="price">₹<?php echo e($price); ?></span>
 <div class="price_type">Full Course</div>
</div>
                            <?php else: ?>
                               <?php if($course->monthly_price): ?> 
                                <div class="course-fees" style="    text-align: right;">
                                  <?php else: ?>
 <div class="course-fees" style="    text-align: left;">
                                  <?php endif; ?>
<span class="price">₹<?php echo e($course->price); ?></span>
 <div class="price_type">Full Course</div>
</div>
                            <?php endif; ?>

                         <?php endif; ?>

                       

                  </div>
                  <?php endif; ?>
                  <?php endif; ?>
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
          <!-- <div class="col-lg-3 my-3 ">
           
            <div class="card mt-5">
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
           
          </div> -->
         
        </div>
      </div>
    </section>
</main>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>