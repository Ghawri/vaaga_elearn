<?php
   use App\Models\Category;
   use App\Models\Board;
   use App\Models\Coupon;
   ?>
<?php 
   $bd = Board::find($course->board_id);
   ?>

<?php $__env->startSection('title'); ?>
<title>  <?php if($bd): ?> <?php echo e($bd->name); ?> - <?php endif; ?> <?php if($pcategory): ?>
   <?php echo e($pcategory->name); ?>

   <?php else: ?>
   <?php echo e($category->name); ?>

   <?php endif; ?> - <?php echo e($course->title); ?> | <?php echo e(env('APP_NAME')); ?>

</title>
<meta name="description" content="<?php echo e($course->meta_description); ?>">
<meta name="keywords" content="<?php echo e($course->meta_keywords); ?>">
<meta property="og:locale" content="en_US" />
<meta property="og:type" content="article" />
<meta property="og:title" content="<?php if($bd): ?> <?php echo e($bd->name); ?> - <?php endif; ?> <?php echo e($category->name); ?> - <?php echo e($course->title); ?> | <?php echo e(env('APP_NAME')); ?>" />
<meta property="og:description" content="<?php echo e($course->meta_description); ?>" />
<meta property="og:url" content="<?php echo e(URL::to('/courses')); ?>/<?php echo e($course->slug); ?>" />
<meta property="og:site_name" content="VaaGa Academy | Online Learning Platforms For School Students" />
<meta property="article:published_time" content="<?php echo e(date('Y-m-d H:i:s',strtotime('-0 days',strtotime($course->created_at)))); ?>" />
<meta property="article:modified_time" content="<?php echo e(date('Y-m-d H:i:s',strtotime('-0 days',strtotime($course->updated_at)))); ?>" />
<meta property="og:image" content="https://www.vaagaacademy.com/storage/uploads/<?php echo e($course->course_image); ?>" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="<?php echo e(env('TWITTER_HANDLE')); ?>" />
<meta name="twitter:title" content="<?php if($bd): ?> <?php echo e($bd->name); ?> - <?php endif; ?> <?php echo e($category->name); ?> - <?php echo e($course->title); ?> | <?php echo e(env('APP_NAME')); ?>" />
<meta name="twitter:description" content="<?php echo e($course->meta_description); ?>" />
<meta name="twitter:image" content="https://www.vaagaacademy.com/storage/uploads/<?php echo e($course->course_image); ?>" />
<link rel="canonical" href="<?php echo e(URL::to('/courses')); ?>/<?php echo e($course->slug); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style type="text/css">
   .accordion-body ul {
   margin-left: 0px !important;
   padding-left: 0px;
   }
   .pricing-box {
   /* border: 1px solid red; */
   padding: 0px 3px;
   margin-bottom: 15px;
   }
   .pricing-box-head {
   background: #4A2A51;
   text-align: center;
   padding: 6px 0px;
   text-transform: uppercase;
   color: #fff;
   border-top-left-radius: 6px;
   border-top-right-radius: 6px;
   font-size: 14px;
   }
   .pricing-box-body {
   background: #f7f7f7;
   /*    padding: 3px 5px;*/
   }
   .price_list_ul{
   text-align: left;
   list-style: none;
   padding-left: 0;
   }
   .bg-dif{
   background: #0000000d;
   }
   ul.price_list_ul li {
   cursor: pointer;
   padding: 3px 3px;
   }
   ul.price_list_ul{
   margin-bottom: 0px;
   }
   ul.price_list_ul li label {
   cursor: pointer;
   }
   ul.price_list_ul li input {
   margin-right: 6px;
   }
   span.saved {
   color: #4CAF50;
   }
   span.old_price {
   text-decoration: line-through;
   font-size: 15px;
   }
   span.pricing_type {
   font-size: 14px;
   color: #979491;
   /*    font-weight: 700;*/
   }
   span.price {
   color: #15db95;
   font-weight: 700;
   font-size: 15px;
   /* margin-top: -11px; */
   }
   .fn18{
   font-size: 18px;
   }
   /* Extra small devices (phones, 600px and down) */
   @media  only screen and (max-width: 600px) {
   .accordion-body ul li a, .accordion-button{
   font-size: 14px;
   }
   }
   /* Small devices (portrait tablets and large phones, 600px and up) */
   @media  only screen and (min-width: 600px) {
   .accordion-body ul li a, .accordion-button{
   font-size: 14px;
   }
   }
   /* Medium devices (landscape tablets, 768px and up) */
   @media  only screen and (min-width: 768px) {
   .accordion-body ul li a, .accordion-button{
   font-size: 14px;
   }
   }
   /* Large devices (laptops/desktops, 992px and up) */
   @media  only screen and (min-width: 992px) {
   .accordion-body ul li a, .accordion-button{
   font-size: 16px;
   }
   }
   .bgx {
   display: inline-block;
   width: 25px;
   height: 25px;
   background: #fff;
   padding: 1px 3px;
   margin-right: 6px;
   border-radius: 24px;
   }
   .bgx img{
   margin-top: -4px;
   }
   .rc-anchor-normal .rc-anchor-content {
   height: 74px;
   width: 52% !important;
   }
   .rc-anchor-normal .rc-anchor-checkbox-label {
   width: auto !important;
   }
   .rc-anchor-normal .rc-anchor-pt {
   margin: 2px 11px 0 0;
   padding-right: 2px;
   position: absolute;
   right: 50%;
   text-align: right;
   width: auto !important;
   }
   .rc-anchor-light {
   background: #f9f9f9;
   color: #bf1e1e !important;
   }
   p{
      color:#000;
   }
   .accordion-button::after {
    flex-shrink: 0;
    width: unset;
    height: var(--bs-accordion-btn-icon-width);
    margin-left: auto;
    content: "";
    background-image: var(--bs-accordion-btn-icon);
    background-repeat: no-repeat;
    background-size: var(--bs-accordion-btn-icon-width);
    transition: var(--bs-accordion-btn-icon-transition);
}
</style>
<script type="application/ld+json">
   {
     "@context": "https://schema.org",
     "@type": "Course",
     "name": "<?php if($bd): ?> <?php echo e($bd->name); ?> - <?php endif; ?> <?php if($pcategory): ?> <?php echo e($pcategory->name); ?> <?php else: ?> <?php echo e($category->name); ?> <?php endif; ?> - <?php echo e($course->title); ?> | <?php echo e(env('APP_NAME')); ?>",
     "description": "VaaGa Academy's online <?php if($bd): ?> <?php echo e($bd->name); ?> - <?php endif; ?> <?php if($pcategory): ?> <?php echo e($pcategory->name); ?> <?php else: ?> <?php echo e($category->name); ?> <?php endif; ?> - <?php echo e($course->title); ?> Coaching provides a dynamic education, merging CBSE curriculum with engaging teaching methods for effective learning.",
     "provider": {
       "@type": "Organization",
       "name": "VaaGa Academy",
       "sameAs": "https://www.vaagaacademy.com/courses/<?php echo e($course->slug); ?>"
     }
   }
</script>
<main>
   <!-- Section -->
   <section class="section bg-gray-100 border-bottom">
      <div class="container">
         <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8 text-center pb-10 wow fadeInUp pt-8" data-wow-duration="0.5s">
               <h1 class="h1 mb-3 text-warning">  
                  <?php if($bd): ?>
                  <?php echo e($bd->name); ?> | 
                  <?php endif; ?>
                  <?php if($pcategory): ?>
                  <?php echo e($pcategory->name); ?>

                  <?php else: ?>
                  <?php echo e($category->name); ?>

                  <?php endif; ?>
                  | <?php echo e($course->title); ?>

               </h1>
               <!-- <div class="nav justify-content-center"><span class="mb-2 pe-3">Lessons: <span class="text-dark"><?php echo e(count($course->lessons)); ?></span></span> <span class="mb-2 pe-3">Student enrolled: <span class="text-dark"><?php echo e($course->students()->count()); ?></span></span> <span class="mb-2 pe-3">Timing: <span class="text-dark">
                  <?php
                     $totalSec=0;
                     foreach($course->lessons as $l){
                     
                     $totalSec += (strtotime("2020-10-10 ".$l->duration) - strtotime("2020-10-10 00:00:00"));
                     
                     }
                     $hrs = (int)($totalSec/3600);
                     $mins = (int)(($totalSec-$hrs*3600)/60);
                      if($hrs>0){
                     
                     echo $hrs." hrs ";
                      }
                      if($mins>0){
                     
                     echo $mins." mins";
                      }
                     
                     ?>
                  </span>
                  </span> <span class="mb-2 text-primary"><?php echo e($course->type); ?></span></div> -->
            </div>
         </div>
      </div>
   </section>
   <!-- End Section --><!-- Section -->
   <section class="section pt-0">
      <div class="container mt-n12">
         <div class="row align-items-start gy-4">
            <div class="col-lg-7 col-xxl-8 wow fadeInUp" data-wow-duration="0.5s">
               <div class="row">
                  <div class="col-md-12">
                     <div class="card shadow-lg">
                        <div class="card-body">
                           <!-- <div class="border-bottom pb-2 mb-3">
                              <h3 class="h4 mb-2"><?php echo e($course->title); ?></h3>
                              </div> -->
                           <h5 class="mb-3 pt-2">Overview</h5>
                           <div class="nav mb-3">
                              <?php if($course): ?>
                              <?php echo $course->description; ?>

                              <?php endif; ?>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php if(count($clist)  > 0): ?>
                  <div class="col-md-12 pt-5">
                     <h3 class="mb-3 fn18">Course Content</h3>
                     <!--  <div class="card shadow-lg ">
                        <div class="card-header">
                            <h3>Course Content</h3>
                        </div>
                        <div class="card-body"> -->
                     <div class="accordion shadow" id="accordionExample_03">
                        <?php $count = 0; ?>
                        <?php $__currentLoopData = $clist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $count++ ?>
                        <div class="accordion-item">
                           <p class="m-0 accordion-header" id="heading_03_<?php echo e($count); ?>">
                              <button class="py-3 accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="" aria-expanded="true" aria-controls="collapse_03_1"><?php echo e($ct->title); ?></button>
                           </p>
                           <div id="" class="accordion-collapse collapse " aria-labelledby="heading_03_<?php echo e($count); ?>" data-bs-parent="#accordionExample_03">
                              <div class="accordion-body">
                                 <ul style="list-style: none;">
                                    <?php $__currentLoopData = $ct->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="mb-3">
                                       <a href="javascript:void(0)" style="cursor:auto;" class="d-flex align-items-center justify-content-between">
                                       <span>
                                       <img src="/frontend/assets/img/icon/play.svg" alt="" class="me-2">
                                       <?php echo e($cl->title); ?>

                                       </span>
                                       <span>
                                       <?php 
                                          if($cl->duration){
                                          $dur=explode(":", $cl->duration);
                                           if($dur[0]!="00"){
                                            echo $dur[0].":".$dur[1].":".$dur[2];
                                           }else{
                                            echo $dur[1].":".$dur[2];
                                           }
                                          }
                                          
                                            ?>
                                       </span>
                                       </a>
                                    </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                 </ul>
                              </div>
                           </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     </div>
                     <!-- </div> -->
                     <!-- </div> -->
                  </div>
                  <?php endif; ?>
               </div>
            </div>
            <div class="col-lg-5 col-xxl-4 sticky-lg-top sticky-lg-top-header wow fadeInUp" data-wow-duration="0.5s">
               <div class="row">
                  <div class="col-md-12">
                     <div class="card shadow-lg">
                        <div class="card-body">
                           <form action="/courses/<?php echo e($course->slug); ?>/buy" method="get" class="priceForm">
                              <!-- <h3 class="h5 mb-4">Buy This Course</h3> -->
                              <div>
                                 <img class="" src="<?php echo e(asset('storage/uploads/'.$course->course_image)); ?>" onerror='this.src="/newassets/img/logo.png"' alt="<?php echo e($course->title); ?>" style="height: 200px;">
                              </div>
                              <!-- @ if(Auth::user())
                              @ if(Auth::user()->hasRole('student')) -->
                              <?php if(1): ?>
                              <?php if(1): ?>
                              <?php if(!$purchased_course): ?>
                              <div class="cus-prie pt-2 pb-2" style="text-align: center;">
                                 <?php
                                    $priceFound=false;
                                    
                                    $cop = new Coupon;
                                    $price = $cop->applyCoupon($course->coupon_id,$course->price); 
                                    $price_1 = $cop->applyCoupon($course->coupon_id_1,$course->price_1); 
                                    $monthly_price = $cop->applyCoupon($course->coupon_id_monthly_price,$course->monthly_price); 
                                    $monthly_price_1 = $cop->applyCoupon($course->coupon_id_monthly_price_1,$course->monthly_price_1); 
                                    $cp = Coupon::find($course->coupon_id);
                                    ?>
                                 <?php if($cp): ?>
                                 <input type="hidden" name="coupon" value="<?php echo e($cp->code); ?>">
                                 <?php endif; ?>
                              </div>
                              <div class="row">
                                 <?php if($course->price_1 || $course->monthly_price_1): ?>
                                 <?php   $priceFound=true; ?>
                                 <div class="col-md-6 col-sm-6" style="padding-left: 0px;padding-right: 0px;">
                                    <div class="pricing-box">
                                       <div class="pricing-box-head">
                                          <div class="bgx">
                                             <img src="/user.png">
                                          </div>
                                          Private Classes
                                       </div>
                                       <div class="pricing-box-body">
                                          <ul class="price_list_ul">
                                             <?php if($course->price_1): ?>
                                             <?php 
                                                $cp = Coupon::find($course->coupon_id_1);
                                                ?>
                                             <li>
                                                <label>
                                                <input type="radio" required class="form-check-input" data-coupon="<?php if($cp): ?> <?php echo e($cp->code); ?> <?php endif; ?>" name="course_mode" value="onetoone_full"> 
                                                <?php if($price_1<$course->price_1): ?>
                                                <span class="old_price">₹<?php echo e(round($course->price_1)); ?></span>
                                                <span class="price">₹<?php echo e(round($price_1)); ?></span>
                                                <?php else: ?>
                                                <span class="price">₹<?php echo e(round($course->price_1)); ?></span>
                                                <?php endif; ?>
                                                <br>
                                                <span class="pricing_type">Full Course</span>
                                                </label>
                                             </li>
                                             <?php endif; ?>
                                             <?php if($course->monthly_price_1): ?>
                                             <?php 
                                                $cp = Coupon::find($course->coupon_id_monthly_price_1);
                                                ?>
                                             <li class="bg-dif">
                                                <label>
                                                <input type="radio" required class="form-check-input"  data-coupon="<?php if($cp): ?> <?php echo e($cp->code); ?> <?php endif; ?>" name="course_mode" value="onetoone_monthly">
                                                <?php if($monthly_price_1<$course->monthly_price_1): ?>
                                                <span class="old_price">₹<?php echo e(round($course->monthly_price_1)); ?></span>
                                                <span class="price">₹<?php echo e(round($monthly_price_1)); ?></span>
                                                <?php else: ?>
                                                <span class="price">₹<?php echo e(round($course->monthly_price_1)); ?></span>
                                                <?php endif; ?>
                                                <br>
                                                <span class="pricing_type">Monthly Subscription</span>
                                                </label>
                                             </li>
                                          </ul>
                                          <?php endif; ?>
                                       </div>
                                    </div>
                                 </div>
                                 <?php endif; ?>
                                 <?php if($course->price || $course->monthly_price): ?>
                                 <?php   $priceFound=true; ?>
                                 <div class="col-md-6 col-sm-6" style="padding-left: 0px;padding-right: 0px;">
                                    <div class="pricing-box">
                                       <div class="pricing-box-head">
                                          <!--<div class="bgx">-->
                                          <!--   <img src="/people.png">-->
                                          <!--</div>-->
                                          Monthly
                                       </div>
                                       <div class="pricing-box-body">
                                          <ul class="price_list_ul">
                                             <?php if($course->price): ?>
                                             <?php 
                                                $cp = Coupon::find($course->coupon_id);
                                                ?>
                                             <li>
                                                <label>
                                                <input type="radio" required class="form-check-input"  data-coupon="<?php if($cp): ?> <?php echo e($cp->code); ?> <?php endif; ?>" name="course_mode" value="onetomany_full">
                                                <?php if($price<$course->price): ?>
                                                <span class="old_price">₹ <?php echo e(round($course->price)); ?></span>
                                                <span class="price">₹<?php echo e(round($price)); ?></span>
                                                <?php else: ?>
                                                <span class="price">₹<?php echo e(round($course->price)); ?></span>
                                                <?php endif; ?> <br>
                                                <span class="pricing_type">Full Course</span>
                                                </label>
                                             </li>
                                             <?php endif; ?>
                                             <?php if($course->monthly_price): ?>
                                             <?php 
                                                $cp = Coupon::find($course->coupon_id_monthly_price);
                                                ?>
                                             <li class="bg-dif">
                                                <label>
                                                <input type="radio" required class="form-check-input"  data-coupon="<?php if($cp): ?> <?php echo e($cp->code); ?> <?php endif; ?>" name="course_mode" value="monthly"> 
                                                <?php if($monthly_price<$course->monthly_price): ?>
                                                <span class="old_price">₹<?php echo e(round($course->monthly_price)); ?></span>
                                                <span class="price">₹<?php echo e(round($monthly_price)); ?></span>
                                                <?php else: ?>
                                                <span class="price">₹<?php echo e(round($course->monthly_price)); ?></span>
                                                <?php endif; ?>
                                                <br>
                                                <span class="pricing_type">Monthly Subscription</span>
                                                </label>
                                             </li>
                                             <?php endif; ?>
                                          </ul>
                                       </div>
                                    </div>
                                 </div>
                                 <?php endif; ?>
                                 <?php if($course->price || $course->quarterly_price): ?>
                                 <?php   $priceFound=true; ?>
                                 <div class="col-md-6 col-sm-6" style="padding-left: 0px;padding-right: 0px;">
                                    <div class="pricing-box">
                                       <div class="pricing-box-head">
                                          <div class="bgx">
                                             <img src="/people.png">
                                          </div>
                                          Group Classes
                                       </div>
                                       <div class="pricing-box-body">
                                          <ul class="price_list_ul">
                                            
                                             <?php if($course->quarterly_price): ?>
                                             <?php 
                                                $cp = Coupon::find($course->coupon_id_quarterly_price);
                                                ?>
                                             <li class="bg-dif">
                                                <label>
                                                <input type="radio" required class="form-check-input"  data-coupon="<?php if($cp): ?> <?php echo e($cp->code); ?> <?php endif; ?>" name="course_mode" value="quarterly"> 
                                                <?php if($monthly_price<$course->monthly_price): ?>
                                                <span class="old_price">₹<?php echo e(round($course->monthly_price)); ?></span>
                                                <span class="price">₹<?php echo e(round($monthly_price)); ?></span>
                                                <?php else: ?>
                                                <span class="price">₹<?php echo e(round($course->quarterly_price)); ?></span>
                                                <?php endif; ?>
                                                <br>
                                                <span class="pricing_type">Quarterly Subscription</span>
                                                </label>
                                             </li>
                                             <?php endif; ?>
                                          </ul>
                                       </div>
                                    </div>
                                 </div>
                                 <?php endif; ?>
                                 <?php if($course->price || $course->full_price): ?>
                                 <?php   $priceFound=true; ?>
                                 <div class="col-md-6 col-sm-6" style="padding-left: 0px;padding-right: 0px;">
                                    <div class="pricing-box">
                                       <div class="pricing-box-head">
                                          <!--<div class="bgx">-->
                                          <!--   <img src="/people.png">-->
                                          <!--</div>-->
                                         Full Course
                                       </div>
                                       <div class="pricing-box-body">
                                          <ul class="price_list_ul">
                                           
                                             <?php if($course->full_price): ?>
                                             <?php 
                                                $cp = Coupon::find($course->coupon_id_full_price);
                                                ?>
                                             <li class="bg-dif">
                                                <label>
                                                <input type="radio" required class="form-check-input"  data-coupon="<?php if($cp): ?> <?php echo e($cp->code); ?> <?php endif; ?>" name="course_mode" value="full"> 
                                                <?php if($monthly_price<$course->monthly_price): ?>
                                                <span class="old_price">₹<?php echo e(round($course->monthly_price)); ?></span>
                                                <span class="price">₹<?php echo e(round($monthly_price)); ?></span>
                                                <?php else: ?>
                                                <span class="price">₹<?php echo e(round($course->full_price)); ?></span>
                                                <?php endif; ?>
                                                <br>
                                                <span class="pricing_type">Full Subscription</span>
                                                </label>
                                             </li>
                                             <?php endif; ?>
                                          </ul>
                                       </div>
                                    </div>
                                 </div>
                                 <?php endif; ?>
                              </div>
                              <div style="text-align: center;">
                                 <?php if($priceFound): ?>
                                 <input type="submit" name="" class="btn btn-warning w-100" value="Buy this course">
                                 <?php else: ?>
                                 <p>You can not purchase this course</p>
                                 <?php endif; ?>
                              </div>
                              <?php else: ?>
                              <div style="text-align: center;
                                 margin-top: 15px;">
                                 <h5>You have already purchased this course</h5>
                                 <a href="/user/dashboard" class="btn btn-warning btn-sm">Visit Dashboard</a>
                              </div>
                              <?php endif; ?>
                              <?php endif; ?>
                              <?php else: ?>
                              <br>
                              <p class="text-center"><br><a href="/userlogin?redirect=<?php echo e(env('APP_URL')); ?>/courses/<?php echo e($course->slug); ?>" class="btn btn-sm btn-warning">Enquire Now</a></p>
                              <?php endif; ?>
                              <?php if($course->duration_text): ?>
                              <!--<div style="text-align: center;margin-bottom: 15px;">-->
                              <!--   Duration : <span style="font-weight: 700;"><?php echo e($course->duration_text); ?></span>-->
                              <!--   <br>-->
                              <!--</div>-->
                              <?php endif; ?>
                           </form>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-12" id="demo">
                     <div class="card shadow-lg mt-5">
                        <div class="card-body">
                           <h3 class="h5 mb-4">Book Free Demo Class</h3>
                           <form class="rd-mailformx" id="demo-form" method="post" action="" >
                              <?php echo csrf_field(); ?> 
                              <input type="hidden" name="course_id" value="<?php echo e($course->id); ?>" />
                              <div class="mb-3">
                                 <input id="contact-name" type="text" name="name" placeholder="Full Name" value="<?php echo e(old('name')); ?>" class="form-control <?php if($errors->has('name')): ?> is-invalid <?php endif; ?>">
                                 <?php if($errors->has('name')): ?>
                                 <div class="invalid-feedback"><?php echo e($errors->first('name')); ?></div>
                                 <?php endif; ?>
                              </div>
                              <div class="mb-3">
                                 <input id="contact-email" type="email" name="email" placeholder="Email"  value="<?php echo e(old('email')); ?>" class="form-control  <?php if($errors->has('email')): ?> is-invalid <?php endif; ?>">
                                 <?php if($errors->has('email')): ?>
                                 <div class="invalid-feedback"><?php echo e($errors->first('email')); ?></div>
                                 <?php endif; ?>
                              </div>
                              <div class="mb-3">
                                 <!-- <input id="contact-phone" type="text" name="phone" placeholder="Phone Number"  value="<?php echo e(old('phone')); ?>" class="form-control  <?php if($errors->has('phone')): ?> is-invalid <?php endif; ?>"> -->
                                 <input id="contact-phone" tyype="tel" value="<?php echo e(old('phone')); ?>"  class="form-control  <?php if($errors->has('phone')): ?> is-invalid <?php endif; ?>" 
                                 oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="10" pattern="\d{10}" placeholder="Phone Number" name="phone" required>
                                 <?php if($errors->has('phone')): ?>
                                 <div class="invalid-feedback"><?php echo e($errors->first('phone')); ?></div>
                                 <?php endif; ?>
                              </div>
                              <div class="mb15">
                                 <div class="g-recaptcha mb-3" data-sitekey="<?php echo e(config('services.recaptcha.site_key')); ?>"></div>
                              </div>
                              <div>
                                 <button class="btn btn-primary w-100 " type="submit">Submit</button>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
                  <!-- <div class="col-md-12">
                     <div class="card mt-5">
                        <div class="card-header bg-transparent p-3"><span class="h5 m-0">Related Course</span></div>
                        <div class="list-group list-group-flush">
                           <a href="#" class="list-group-item list-group-item-action d-flex py-3">
                              <div>
                                 <div class="avatar rounded overflow-hidden"><img src="<?php echo e(asset('storage/uploads/1671613939-2.png')); ?>" title="" alt=""></div>
                              </div>
                              <div class="ps-3">
                                 <h6>Demo Course 1</h6>
                                
                                  <span>₹ 5000</span>
                              </div>
                           </a>
                           <a href="#" class="list-group-item list-group-item-action d-flex py-3">
                              <div>
                                 <div class="avatar rounded overflow-hidden"><img src="<?php echo e(asset('storage/uploads/1671613939-2.png')); ?>" title="" alt=""></div>
                              </div>
                              <div class="ps-3">
                                 <h6>Demo Course 1</h6>
                                 
                                 <span>₹ 5000</span>
                              </div>
                           </a>
                          
                          
                        </div>
                     </div>
                     </div> -->
               </div>
            </div>
         </div>
      </div>
      </div>
   </section>
   <!-- End Section -->
</main>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page_js'); ?>
<script>
   function onSubmit(token) {
         console.log(token);
       document.getElementById("demo-form").submit();
     }
   $('input[name="course_mode"]').on('click',function(){
      $('input[name="coupon"]').val($(this).data('coupon'));
   })
   
</script>
<?php if(Session::has('success')) { ?>
<script>
   $(document).ready(function(){
   
   
     Swal.fire({
    position: 'top-center',
    icon: 'success',
    title: 'Thank You For Choosing VaaGa Academy.',
    text: '',
    showConfirmButton: true,
    timer: 4500
     })
   
   });
</script>
<?php } ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.sub-master', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>