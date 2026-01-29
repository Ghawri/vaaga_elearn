<?php
use App\Models\TeacherProfile;

?>



<?php $__env->startSection('title', __('strings.backend.dashboard.title').' | '.app_name()); ?>

<?php $__env->startPush('after-styles'); ?>
    <style>
        .trend-badge-2 {
            top: -10px;
            left: -52px;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            position: absolute;
            padding: 40px 40px 12px;
            -webkit-transform: rotate(-45deg);
            transform: rotate(-45deg);
            background-color: #ff5a00;
        }

        .progress {
            background-color: #b6b9bb;
            height: 2em;
            font-weight: bold;
            font-size: 0.8rem;
            text-align: center;
        }

        .best-course-pic {
            background-color: #333333;
            background-position: center;
            background-size: cover;
            height: 150px;
            width: 100%;
            background-repeat: no-repeat;
        }


    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <strong><?php echo app('translator')->getFromJson('strings.backend.dashboard.welcome'); ?> <?php echo e($logged_in_user->name); ?>! </strong>
                </div><!--card-header-->
                <div class="card-body">
                    <div class="row">
                        <?php if(auth()->user()->hasRole('student')): ?>

<!--
                            <?php if(count($pending_orders) > 0): ?>
                                <div class="col-12">
                                    <h4><?php echo app('translator')->getFromJson('labels.backend.dashboard.pending_orders'); ?></h4>
                                </div>
                                <div class="col-12 text-center">

                                    <table class="table table table-bordered table-striped">
                                        <thead>
                                        <tr>

                                            <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                            <th><?php echo app('translator')->getFromJson('labels.backend.orders.fields.reference_no'); ?></th>
                                            <th><?php echo app('translator')->getFromJson('labels.backend.orders.fields.items'); ?></th>
                                            <th><?php echo app('translator')->getFromJson('labels.backend.orders.fields.amount'); ?>
                                                <small>(in <?php echo e($appCurrency['symbol']); ?>)</small>
                                            </th>
                                            <th><?php echo app('translator')->getFromJson('labels.backend.orders.fields.payment_status.title'); ?></th>
                                            <th><?php echo app('translator')->getFromJson('labels.backend.orders.fields.date'); ?></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $__currentLoopData = $pending_orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $key++ ?>
                                            <tr>
                                                <td>
                                                    <?php echo e($key); ?>

                                                </td>
                                                <td>
                                                    <?php echo e($item->reference_no); ?>

                                                </td>
                                                <td>
                                                    <?php $__currentLoopData = $item->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$subitem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php $key++ ?>
                                                        <?php if($subitem->item != null): ?>
                                                            <?php echo e($key.'. '.$subitem->item->title); ?> <br>
                                                        <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </td>
                                                <td>
                                                    <?php echo e($item->amount); ?>

                                                </td>
                                                <td>
                                                    <?php if($item->status == 0): ?>
                                                        <?php echo app('translator')->getFromJson('labels.backend.dashboard.pending'); ?>
                                                    <?php elseif($item->status == 1): ?>
                                                        <?php echo app('translator')->getFromJson('labels.backend.dashboard.success'); ?>
                                                    <?php elseif($item->status == 2): ?>
                                                        <?php echo app('translator')->getFromJson('labels.backend.dashboard.failed'); ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php echo e($item->created_at->format('d-m-Y h:i:s')); ?>

                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>

                            <?php endif; ?>

                        -->

<div class="col-12">
                                <h4>My Courses</h4>
                            </div>
                         <div class="col-12 text-center">

                                    <table class="table table table-bordered table-striped">
                                        <thead>
                                        <tr>

                                            <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                            <th>Course Name</th>
                                            <th>Course category</th>

                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php $count=0 ?>
                                        <?php $__currentLoopData = $purchased_courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $count++ ?>

                                            <tr>
                                               <td><?php echo e($count); ?></td>

                                                <td><a href="/course/study/<?php echo e($item->slug); ?>/" target="_blank"><?php echo e($item->title); ?></a></td>
                                                 <td><a href="javascript:void(0)"
                                                   class="bg-success text-decoration-none px-2 p-1"><?php echo e($item->category->name); ?></a></td>
                                                  <td>
                                                      <a href="<?php echo e(route('classes.show', [$item->slug])); ?>" class="btn btn-primary">Classes</a>
                                                  </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                                         <?php $__currentLoopData = $purchased_bundles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bundle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>


                                    <?php if(count($bundle->courses) > 0): ?>
                                        <?php $__currentLoopData = $bundle->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $count++ ?>
                                          <tr>
                                               <td><?php echo e($count); ?></td>
                                                <td><?php echo e($item->title); ?></td>
                                                 <td><a href="javascript:void(0)"
                                                   class="bg-success text-decoration-none px-2 p-1"><?php echo e($item->category->name); ?></a></td>
                                                  <td>
                                                      <a href="<?php echo e(route('classes.show', [$item->slug])); ?>" class="btn btn-primary">Classes</a>
                                                  </td>
                                            </tr>



                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>

<!--
                            <div class="col-12">
                                <h4><?php echo app('translator')->getFromJson('labels.backend.dashboard.my_courses'); ?></h4>
                            </div>


                            <?php if(count($purchased_courses) > 0): ?>
                                <?php $__currentLoopData = $purchased_courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <div class="col-md-3">
                                        <div class="best-course-pic-text position-relative border">
                                            <div class="best-course-pic position-relative overflow-hidden"
                                                 <?php if($item->course_image != ""): ?> style="background-image: url(<?php echo e(asset('storage/uploads/'.$item->course_image)); ?>)" <?php endif; ?>>

                                                <?php if($item->trending == 1): ?>
                                                    <div class="trend-badge-2 text-center text-uppercase">
                                                        <i class="fas fa-bolt"></i>
                                                        <span><?php echo app('translator')->getFromJson('labels.backend.dashboard.trending'); ?> </span>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="course-rate ul-li">
                                                    <ul>
                                                        <?php for($i=1; $i<=(int)$item->rating; $i++): ?>
                                                            <li><i class="fas fa-star"></i></li>
                                                        <?php endfor; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="best-course-text d-inline-block w-100 p-2">
                                                <div class="course-title mb20 headline relative-position">
                                                    <h5>
                                                        <a href="<?php echo e(route('courses.show', [$item->slug])); ?>"><?php echo e($item->title); ?></a>
                                                    </h5>
                                                </div>
                                                <div class="course-meta d-inline-block w-100 ">
                                                    <div class="d-inline-block w-100 0 mt-2">
                                                     <span class="course-category float-left">
                                                <a href="<?php echo e(route('courses.category',['category'=>$item->category->slug])); ?>"
                                                   class="bg-success text-decoration-none px-2 p-1"><?php echo e($item->category->name); ?></a>
                                            </span>
                                                        <span class="course-author float-right">
                                                 <?php echo e($item->students()->count()); ?>

                                                            <?php echo app('translator')->getFromJson('labels.backend.dashboard.students'); ?>
                                            </span>
                                                    </div>

                                                    <div class="progress my-2">
                                                        <div class="progress-bar"
                                                             style="width:<?php echo e($item->progress()); ?>%">
                                                            <?php echo app('translator')->getFromJson('labels.backend.dashboard.completed'); ?>
                                                            <?php echo e($item->progress()); ?> %
                                                        </div>
                                                    </div>
                                                    <?php if($item->progress() == 100): ?>
                                                        <?php if(!$item->isUserCertified()): ?>
                                                            <form method="post"
                                                                  action="<?php echo e(route('admin.certificates.generate')); ?>">
                                                                <?php echo csrf_field(); ?>
                                                                <input type="hidden" value="<?php echo e($item->id); ?>"
                                                                       name="course_id">
                                                                <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                                        id="finish"><?php echo app('translator')->getFromJson('labels.frontend.course.finish_course'); ?></button>
                                                            </form>
                                                        <?php else: ?>
                                                            <div class="alert alert-success px-1 text-center mb-0">
                                                                <?php echo app('translator')->getFromJson('labels.frontend.course.certified'); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="col-12 text-center">
                                    <h4 class="text-center"><?php echo app('translator')->getFromJson('labels.backend.dashboard.no_data'); ?></h4>
                                    <a class="btn btn-primary"
                                       href="<?php echo e(route('courses.all')); ?>"><?php echo app('translator')->getFromJson('labels.backend.dashboard.buy_course_now'); ?>
                                        <i class="fa fa-arrow-right"></i></a>
                                </div>
                            <?php endif; ?>
                            <?php if(count($purchased_bundles) > 0): ?>

                                <div class="col-12 mt-5">
                                    <h4><?php echo app('translator')->getFromJson('labels.backend.dashboard.my_course_bundles'); ?></h4>
                                </div>
                                <?php $__currentLoopData = $purchased_bundles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bundle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $key++ ?>
                                    <div class="col-12"><h5><a
                                                    href="<?php echo e(route('bundles.show',['slug'=>$bundle->slug ])); ?>">
                                                <?php echo e($key.'. '.$bundle->title); ?></a></h5>
                                    </div>
                                    <?php if(count($bundle->courses) > 0): ?>
                                        <?php $__currentLoopData = $bundle->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="col-md-3 mb-5">
                                                <div class="best-course-pic-text position-relative border">
                                                    <div class="best-course-pic position-relative overflow-hidden"
                                                         <?php if($item->course_image != ""): ?> style="background-image: url(<?php echo e(asset('storage/uploads/'.$item->course_image)); ?>)" <?php endif; ?>>

                                                        <?php if($item->trending == 1): ?>
                                                            <div class="trend-badge-2 text-center text-uppercase">
                                                                <i class="fas fa-bolt"></i>
                                                                <span><?php echo app('translator')->getFromJson('labels.backend.dashboard.trending'); ?> </span>
                                                            </div>
                                                        <?php endif; ?>

                                                        <div class="course-rate ul-li">
                                                            <ul>
                                                                <?php for($i=1; $i<=(int)$item->rating; $i++): ?>
                                                                    <li><i class="fas fa-star"></i></li>
                                                                <?php endfor; ?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="best-course-text d-inline-block w-100 p-2">
                                                        <div class="course-title mb20 headline relative-position">
                                                            <h5>
                                                                <a href="<?php echo e(route('courses.show', [$item->slug])); ?>"><?php echo e($item->title); ?></a>
                                                            </h5>
                                                        </div>
                                                        <div class="course-meta d-inline-block w-100 ">
                                                            <div class="d-inline-block w-100 0 mt-2">
                                                     <span class="course-category float-left">
                                                <a href="<?php echo e(route('courses.category',['category'=>$item->category->slug])); ?>"
                                                   class="bg-success text-decoration-none px-2 p-1"><?php echo e($item->category->name); ?></a>
                                            </span>
                                                                <span class="course-author float-right">
                                                 <?php echo e($item->students()->count()); ?>

                                                                    <?php echo app('translator')->getFromJson('labels.backend.dashboard.students'); ?>
                                            </span>
                                                            </div>

                                                            <div class="progress my-2">
                                                                <div class="progress-bar"
                                                                     style="width:<?php echo e($item->progress()); ?>%"><?php echo e($item->progress()); ?>

                                                                    %
                                                                    <?php echo app('translator')->getFromJson('labels.backend.dashboard.completed'); ?>
                                                                </div>
                                                            </div>
                                                            <?php if($item->progress() == 100): ?>
                                                                <?php if(!$item->isUserCertified()): ?>
                                                                    <form method="post"
                                                                          action="<?php echo e(route('admin.certificates.generate')); ?>">
                                                                        <?php echo csrf_field(); ?>
                                                                        <input type="hidden" value="<?php echo e($item->id); ?>"
                                                                               name="course_id">
                                                                        <button class="btn btn-success btn-block text-white mb-3 text-uppercase font-weight-bold"
                                                                                id="finish"><?php echo app('translator')->getFromJson('labels.frontend.course.finish_course'); ?></button>
                                                                    </form>
                                                                <?php else: ?>
                                                                    <div class="alert alert-success px-1 text-center mb-0">
                                                                        <?php echo app('translator')->getFromJson('labels.frontend.course.certified'); ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            -->
                    </div>
                    <?php endif; ?>
                    <?php elseif(auth()->user()->hasRole('teacher')): ?>
                       

                        <?php if(auth()->user()->active): ?>
                            <div class="col-12">
                            <div class="row">
                                <div class="col-md-4 col-12 border-right">
                                    <div class="row">
                                        <div class="col-12">
                                            <a href="<?php echo e(route('admin.teacher-course-list')); ?>" style="text-decoration: none;">
                                            <div class="card text-white bg-primary text-center">
                                                <div class="card-body">
                                                    <h2 class=""><?php echo e(count(auth()->user()->courses) + count(auth()->user()->bundles)); ?></h2>
                                                    <h5> Subjects Assigned</h5>
                                                </div>
                                            </div></a>
                                        </div>
                                        <div class="col-12">
                                            <a href="<?php echo e(route('admin.teacher-student-list')); ?>" style="text-decoration: none;">
                                            <div class="card text-white bg-success text-center">
                                                <div class="card-body">
                                                    <h2 class=""><?php echo e($students_count); ?></h2>
                                                    <h5><?php echo app('translator')->getFromJson('labels.backend.dashboard.students_enrolled'); ?></h5>
                                                </div>
                                            </div></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8 col-12 ">
                                    <div class="d-inline-block form-group w-100">
                                        <h4 class="mb-0">Subjects you Opted 
                                        </h4>

                                    </div>
                                    <table class="table table-responsive-sm table-striped">
                                        
                                        <?php 

                                        $tp = TeacherProfile::where('user_id',Auth::user()->id)->first();
                                        $subjects = [];
                                        if($tp){
                                        if($tp->subject_teach){
                                            $subjects = json_decode($tp->subject_teach,true);
                                        }
                                    }
                                        ?>


                                        <tbody>
                                            <?php if(is_array($subjects)): ?>
                                        <?php if(count($subjects) > 0): ?>
                                            <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                   
                                                    <td><?php echo e($item); ?></td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3"><?php echo app('translator')->getFromJson('labels.backend.dashboard.no_data'); ?></td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php else: ?>

<tr>
                                                <td colspan="3"><?php echo e($tp->subject_teach); ?></td>
                                            </tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                             <!--    <div class="col-md-4 col-12">
                                    <div class="d-inline-block form-group w-100">
                                        <h4 class="mb-0"><?php echo app('translator')->getFromJson('labels.backend.dashboard.recent_messages'); ?> <a
                                                    class="btn btn-primary float-right"
                                                    href="<?php echo e(route('admin.messages')); ?>"><?php echo app('translator')->getFromJson('labels.backend.dashboard.view_all'); ?></a>
                                        </h4>
                                    </div>


                                    <table class="table table-responsive-sm table-striped">
                                        <thead>
                                        <tr>
                                            <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.message_by'); ?></td>
                                            <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.message'); ?></td>
                                            <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.time'); ?></td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php if(count($threads) > 0): ?>
                                            <?php $__currentLoopData = $threads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>
                                                        <a target="_blank"
                                                           href="<?php echo e(asset('/user/messages/?thread='.$item->id)); ?>"><?php echo e($item->title); ?></a>
                                                    </td>
                                                    <td><?php echo e($item->lastMessage->body); ?></td>
                                                    <td><?php echo e($item->lastMessage->created_at->diffForHumans()); ?></td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3"><?php echo app('translator')->getFromJson('labels.backend.dashboard.no_data'); ?></td>
                                            </tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div> -->
                            </div>
                        </div>
                        <?php else: ?>
                            <div class="col-md-12">
                                
                                <div class="card text-center">
                                    <div class="card-body">
                                       <h1>Thank you for registering at <?php echo e(env('PROJECT_NAME')); ?></h1>
                                       <p>Your Account is under Review</p>

                                       <p> Read our terms and conditions: <a href="/tutor-terms-and-conditions" target="_blank">Click here</a> </p>
                                    </div>
                                </div>
                                   
                            </div>

                        <?php endif; ?>
                        

                    <?php elseif(auth()->user()->hasRole('administrator')): ?>
                        <div class="col-md-4 col-12">
                            <a href="<?php echo e(route('admin.courses.index')); ?>" style="text-decoration: none;">
                            <div class="card text-white bg-dark text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($courses_count); ?></h1>
                                    <h3>Courses</h3>
                                </div>
                            </div>
                            </a>
                        </div>

                        <div class="col-md-4 col-12">
                            <a href="<?php echo e(route('admin.students.index')); ?>" style="text-decoration: none;">
                            <div class="card text-white bg-light text-dark text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($students_count); ?></h1>
                                    <h3><?php echo app('translator')->getFromJson('labels.backend.dashboard.students'); ?></h3>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-md-4 col-12">
                            <a href="<?php echo e(route('admin.teachers.index')); ?>" style="text-decoration: none;">
                            <div class="card text-white bg-primary text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($teachers_count); ?></h1>
                                    <h3>Tutors</h3>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-md-4 col-12">
                            <a href="<?php echo e(route('admin.demo_requests')); ?>" style="text-decoration: none;">
                            <div class="card text-white bg-info text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($enquiry_count); ?></h1>
                                    <h3>Enquiry</h3>
                                </div>
                            </div>
                            </a>
                        </div>
                        
                        <div class="col-md-4 col-12">
                            <a href="/user/report/sales" style="text-decoration: none;">
                            <div class="card text-white bg-warning text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($course_purchased_count->where('status','1')->sum('amount')+$course_subs_purchased_count->where('status','1')->sum('amount')); ?></h1>
                                    <h3>Total Earning</h3>
                                </div>
                            </div>
                            </a>
                        </div>
                     <div class="col-md-4 col-12">
                            <a href="/user/payments-stat" style="text-decoration: none;">
                            <div class="card text-white bg-danger text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($balance); ?></h1>
                                    <h3>Tutor Balance</h3>
                                </div>
                            </div>
                            </a>
                        </div> 
                     <div class="col-md-4 col-12">
                            <a href="/user/batches" style="text-decoration: none;">
                            <div class="card text-white bg-danger text-center py-3">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($batch); ?></h1>
                                    <h3>Batch</h3>
                                </div>
                            </div>
                            </a>
                        </div> 
                       <!--  <div class="col-md-4 col-12">
                            <a href="#" style="text-decoration: none;">
                            <div class="card text-white bg-secondary text-center py-3">
                                <div class="card-body">
                                    <?php
                                    $total_amount = $course_purchased_count->sum('amount');
                                    $amount_paid = $teacher_payment_count->sum('amount');
                                    ?>
                                    <h1 class=""><?php echo e($total_amount - $amount_paid); ?></h1>
                                    <h3>Total Due</h3>
                                </div>
                            </div>
                            </a>
                        </div> -->
                        <div class="col-md-4 col-12">
                            <a href="<?php echo e(route('admin.orders.index')); ?>" style="text-decoration: none;">
                            <div class="card text-white text-center py-3" style="background-color: #8823c975;">
                                <div class="card-body">
                                    <h1 class=""><?php echo e($course_purchased_count->where('status','1')->count()); ?></h1>
                                    <h3>Course Purchased</h3>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-md-12 col-12 border-right">
                            <div class="d-inline-block form-group w-100">
                                <h4 class="mb-0"><?php echo app('translator')->getFromJson('labels.backend.dashboard.recent_orders'); ?> <a
                                            class="btn btn-primary float-right"
                                            href="<?php echo e(route('admin.orders.index')); ?>"><?php echo app('translator')->getFromJson('labels.backend.dashboard.view_all'); ?></a>
                                </h4>

                            </div>
                            <table class="table table-responsive-sm table-striped">
                                <thead>
                                <tr>
                                    <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.ordered_by'); ?></td>
                                    <td>Phone</td>
                                    <td>Email</td>
                                    <td>Course Mode</td>
                                    <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.amount'); ?></td>
                                    <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.time'); ?></td>
                                    <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.view'); ?></td>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if(count($recent_orders) > 0): ?>
                                    <?php $__currentLoopData = $recent_orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($item->user): ?>
                                        <tr>
                                            <td>
                                                <?php echo e($item->user->full_name); ?>

                                            </td>
                                            <td><?php echo e($item->user->phone); ?></td>
                                            <td><?php echo e($item->user->email); ?></td>
                                            <td><?php echo e(getCourseType($item->course_mode)); ?></td>
                                            <td><?php echo e($item->amount.' '.$appCurrency['symbol']); ?></td>
                                            <td><?php echo e($item->created_at->diffforhumans()); ?></td>
                                            <td><a class="btn btn-sm btn-primary"
                                                   href="<?php echo e(route('admin.orders.show', $item->id)); ?>" target="_blank"><i
                                                            class="fa fa-arrow-right"></i></a></td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4"><?php echo app('translator')->getFromJson('labels.backend.dashboard.no_data'); ?></td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <!--<div class="col-md-6 col-12">-->
                        <!--    <div class="d-inline-block form-group w-100">-->
                        <!--        <h4 class="mb-0"><?php echo app('translator')->getFromJson('labels.backend.dashboard.recent_contact_requests'); ?> <a-->
                        <!--                    class="btn btn-primary float-right"-->
                        <!--                    href="<?php echo e(route('admin.contact-requests.index')); ?>"><?php echo app('translator')->getFromJson('labels.backend.dashboard.view_all'); ?></a>-->
                        <!--        </h4>-->

                        <!--    </div>-->
                        <!--    <table class="table table-responsive-sm table-striped">-->
                        <!--        <thead>-->
                        <!--        <tr>-->
                        <!--            <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.name'); ?></td>-->
                        <!--            <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.email'); ?></td>-->
                        <!--            <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.message'); ?></td>-->
                        <!--            <td><?php echo app('translator')->getFromJson('labels.backend.dashboard.time'); ?></td>-->
                        <!--        </tr>-->
                        <!--        </thead>-->
                        <!--        <tbody>-->
                        <!--        <?php if(count($recent_contacts) > 0): ?>-->
                        <!--            <?php $__currentLoopData = $recent_contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
                        <!--                <tr>-->
                        <!--                    <td>-->
                        <!--                        <?php echo e($item->name); ?>-->
                        <!--                    </td>-->
                        <!--                    <td><?php echo e($item->email); ?></td>-->
                        <!--                    <td><?php echo e($item->message); ?></td>-->
                        <!--                    <td><?php echo e($item->created_at->diffforhumans()); ?></td>-->
                        <!--                </tr>-->
                        <!--            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
                        <!--        <?php else: ?>-->
                        <!--            <tr>-->
                        <!--                <td colspan="4"><?php echo app('translator')->getFromJson('labels.backend.dashboard.no_data'); ?></td>-->

                        <!--            </tr>-->
                        <!--        <?php endif; ?>-->
                        <!--        </tbody>-->
                        <!--    </table>-->
                        <!--</div>-->

                    <?php else: ?>
                        <div class="col-12">
                            <h1><?php echo app('translator')->getFromJson('labels.backend.dashboard.title'); ?></h1>
                        </div>
                    <?php endif; ?>
                </div>
            </div><!--card-body-->
        </div><!--card-->
    </div><!--col-->

     <?php if(auth()->user()->hasRole('teacher')): ?>
        <?php if(auth()->user()->active == ''): ?>
        <?php
           $tpl = json_encode($teacher_profile_list->payment_details);
           ?>
            <?php if($teacher_profile_list->payment_details == Null): ?>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <strong>Bank Deatils</strong>
                </div><!--card-header-->
                <div class="card-body">

                    <form method="post" action="<?php echo e(route('admin.teacher_bank_details_create')); ?>">
                        <?php echo csrf_field(); ?>
                      <div class="form-row">
                        <div class="form-group col-md-6">
                          <label for="Bankname">Bank Name <span class="text-danger">*</span></label>
                          <input type="text" class="form-control " value="<?php echo e(old('bank_name')); ?>" name="bank_name" id="Bankname">
                        
                        </div>
                        <div class="form-group col-md-6">
                          <label for="Ifscode">IFSC Code <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" value="<?php echo e(old('ifsc_code')); ?>" name="ifsc_code" id="Ifscode">
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-group col-md-6">
                          <label for="Accountnumber">Account Number <span class="text-danger">*</span></label>
                          <input type="number" class="form-control" value="<?php echo e(old('account_number')); ?>" name="account_number" id="Accountnumber">
                        </div>
                        <div class="form-group col-md-6">
                          <label for="Accountname">Account Name <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" value="<?php echo e(old('account_name')); ?>" name="account_name" id="Accountname">
                        </div>
                      </div>
                      <div class="form-row" >
                        <div class="form-group col-md-12" style="text-align: end;">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                      </div>
                      
                    </form>
                </div>
            </div>
        </div>
            <?php endif; ?>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <strong>Document</strong>
                </div><!--card-header-->
                <div class="card-body">
                     <form method="post" action="<?php echo e(route('admin.teacher_document_approof_create')); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                      <div class="form-row">
                        <div class="form-group col-md-6">
                          <label>Aadhar Card <span class="text-danger">*</span></label>
                          <input type="file" onchange="loadFile(event)" class="form-control aadharUplod" name="aadhar_card_photo" >
                            <div class="mx-auto mt-3">
                                <img id="output" class="">
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                          <label>Pan Card <span class="text-danger">*</span></label>
                          <input type="file"  onchange="panUpload(event)" class="form-control" name="pan_card_photo">
                          <div class="mx-auto mt-3">
                                <img id="output_pan">
                                </div>
                        </div>
                        
                        <div class="form-group col-md-6">
                          <label>Photo ID proof <span class="text-danger">*</span></label>
                          <input type="file"  onchange="idUpload(event)" class="form-control" name="photo_id_proof">
                          <div class="mx-auto mt-3">
                                <img id="output_id">
                                </div>
                            </div>
                        </div>
                      
                        <div class="form-group col-md-6" style="">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                      </div>

                      
                      
                    </form>
                </div>
            </div>
        </div>


         <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <strong>Upload Video/PPT</strong>
                </div><!--card-header-->
                <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                    <form method="post" action="<?php echo e(route('admin.teacher-ppt-video-store')); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="">
                            <label for="ppt_title">Title</label>
                            <input type="text" id="ppt_title" name="ppt_title" class="form-control" required>
                        </div>
                        <div class="mt-4">
                            <label for="ppt_file">Files</label>
                            <input type="file" id="ppt_file" accept=".doc, .docx,.ppt, .pptx" required name="ppt_file" class="form-control">
                        </div>
                       
                        <button type="submit"class="btn btn-primary mt-4" style="margin-left: 16px;">Upload</button>

                        </form>
                    </div>
                    <div class="col-md-6">
                        <table class="table">
                            <thead>
                              <tr>
                                <th>Sl</th>
                                <th>Title</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sl = 1;
                                ?>
                                <?php $__currentLoopData = $teacher_ppt_video; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tppt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($sl++); ?></td>
                                    <td><?php echo e($tppt->title); ?></td>
                                    <td>
                                        <a href="<?php echo e(asset($tppt->file_path)); ?>" class="btn btn-primary" target="_blank">View</a>
                                        <a href="delete/<?php echo e($tppt->id); ?>" class="btn  btn-danger">Delete</a>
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

        <?php endif; ?>
    <?php endif; ?>
    <script>

var loadFile = function(event) {
    var output = document.getElementById('output');
    output.src = URL.createObjectURL(event.target.files[0]);
    // output.style.width = "00px";
    output.style.height = "200px";
    output.onload = function() {
      URL.revokeObjectURL(output.src) // free memory
    }
  };

  var panUpload = function(event) {
    var output = document.getElementById('output_pan');
    output.src = URL.createObjectURL(event.target.files[0]);
    // output.style.width = "100px";
    output.style.height = "200px";
    output.onload = function() {
      URL.revokeObjectURL(output.src) // free memory
    }
  };

//   var newPLUpload = function(event) {
//     var output = document.getElementById('output_new');
//     output.src = URL.createObjectURL(event.target.files[0]);
//     // output.style.width = "100px";
//     output.style.height = "200px";
//     output.onload = function() {
//       URL.revokeObjectURL(output.src) // free memory
//     }
//   };

  
    </script>

    <!-- input table -->
     <script>
        // Add event listener to display selected file name
        const fileInput = document.getElementById('imageUpload');
        const fileNameDisplay = document.querySelector('.file-name');

        fileInput.addEventListener('change', function() {
            if (fileInput.files.length > 0) {
                fileNameDisplay.textContent = `Selected file: ${fileInput.files[0].name}`;
            } else {
                fileNameDisplay.textContent = 'No file selected';
            }
        });

        // Add event listener to add image title and image name to the table
        const addImageButton = document.getElementById('addImage');
        const imageTable = document.getElementById('imageTable');
        const titleInput = document.getElementById('titleInput');

        addImageButton.addEventListener('click', function() {
            const imageTitle = titleInput.value;
            const imageFileName = fileNameDisplay.textContent.split(': ')[1]; // Extract the image file name

            if (imageTitle && imageFileName) {
                const newRow = document.createElement('tr');
                const titleCell = document.createElement('td');
                titleCell.textContent = imageTitle;
                const nameCell = document.createElement('td');
                nameCell.textContent = imageFileName; // Display the image file name
                newRow.appendChild(titleCell);
                newRow.appendChild(nameCell);
                imageTable.appendChild(newRow);

                // Clear the input fields
                titleInput.value = '';
                fileNameDisplay.textContent = 'No file selected';
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>