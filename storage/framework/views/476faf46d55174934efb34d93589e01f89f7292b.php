<?php
use App\Models\UserNotification;
?>

<?php $request = app('Illuminate\Http\Request'); ?>

<style type="text/css">
    .sidebar .nav-dropdown.open>.nav-dropdown-items {

        background: #262a2e;
    }
</style>

<div class="sidebar">
    <nav class="sidebar-nav">
        <ul class="nav">
            <li class="nav-title">
                <?php echo app('translator')->getFromJson('menus.backend.sidebar.general'); ?>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/dashboard'))); ?>"
                    href="<?php echo e(route('admin.dashboard')); ?>">
                    <i class="nav-icon icon-speedometer"></i> <?php echo app('translator')->getFromJson('menus.backend.sidebar.dashboard'); ?>
                </a>
            </li>


            <!--=======================Custom menus===============================-->

            <!--  <?php if($logged_in_user->isAdmin()): ?>
<li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'students' ? 'active' : ''); ?>"
                       href="/user/students">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">Students</span>
                    </a>
                </li>
<?php endif; ?> -->

            <?php if($logged_in_user->isAdmin()): ?>
                <!--  <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'teachers' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.teachers.index')); ?>">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">Tutors</span>
                    </a>
                </li>
                 <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'teachers-availability' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.teachers_course_availability')); ?>">
                        <i class="nav-icon icon-calendar"></i>
                        <span class="title">Tutor availability</span>
                    </a>
                </li> -->
            <?php endif; ?>

            <!--  <?php if($logged_in_user->isAdmin()): ?>
<li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'teacher-payments' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.teacher_payments')); ?>">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">Teacher Payment</span>
                    </a>
                </li>
<?php endif; ?> -->

            <?php if(Auth::user()->is_type == 'btob'): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo e($request->segment(2) == 'btob-users' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.btob.user.lists')); ?>">
                        <i class="nav-icon icon-user"></i>
                        <span class="title">Users</span>
                    </a>
                </li>
            <?php endif; ?>




            <?php if($logged_in_user->isAdmin()): ?>
                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/orders*']), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="#">
                        <i class="nav-icon icon-puzzle"></i> Orders Menu


                    </a>

                    <ul class="nav-dropdown-items">

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('order_access')): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(1) == 'orders' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.orders.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.orders.title'); ?></span>
                                </a>
                            </li>

                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(1) == 'subscriptions' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.subscription.index')); ?>">
                                    <span class="title">Subscriptions</span>
                                </a>
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(1) == 'subscription-reports' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.subscription.report')); ?>">
                                    <span class="title">Subscription Dues Report</span>
                                </a>
                            </li>

                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(1) == 'gst-reports' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.gst.report')); ?>">
                                    <span class="title">GST Report</span>
                                </a>
                            </li>
                        <?php endif; ?>

                    </ul>
                </li>
            <?php endif; ?>


            <?php if($logged_in_user->isAdmin()): ?>
                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/teachers*']), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="#">
                        <i class="nav-icon icon-puzzle"></i> Tutors Menu


                    </a>

                    <ul class="nav-dropdown-items">

                        <li class="nav-item ">
                            <a class="nav-link <?php echo e($request->segment(2) == 'teacher-attendance' ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.teacher_attendance')); ?>">
                                <span class="title">Tutors Attendance</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link <?php echo e($request->segment(2) == 'teachers' ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.teachers.index')); ?>">
                                <span class="title">Tutors</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link <?php echo e($request->segment(2) == 'teachers-availability' ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.teachers_course_availability')); ?>">
                                <span class="title">Tutor availability</span>
                            </a>
                        </li>

                    </ul>
                </li>
            <?php endif; ?>
            <?php if($logged_in_user->isAdmin()): ?>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'enquiry-list' ? 'active' : ''); ?>"
                        href="/user/enquiry-list">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">Enquiries</span>
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'b-to-b-lists' ? 'active' : ''); ?>"
                        href="/user/b-to-b-lists">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">B to B Client</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if($logged_in_user->isAdmin()): ?>
                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/teachers*']), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="#">
                        <i class="nav-icon icon-puzzle"></i> Students Menu


                    </a>

                    <ul class="nav-dropdown-items">

                        <li class="nav-item ">
                            <a class="nav-link <?php echo e($request->segment(2) == 'student' ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.students.index')); ?>">
                                <span class="title">Students</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link <?php echo e($request->segment(2) == 'demo-requests' ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.demo_requests')); ?>">
                                <span class="title">Demo Requests</span>
                            </a>
                        </li>

                    </ul>
                </li>
            <?php endif; ?>

            <?php if($logged_in_user->hasRole('teacher')): ?>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'teacher-attendance' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.teacher_attendance')); ?>">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">Tutors Attendance</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if($logged_in_user->isAdmin()): ?>
            <?php endif; ?>

            <?php if($logged_in_user->isAdmin()): ?>
                <!--   <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'student' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.students.index')); ?>">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">Students</span>
                    </a>
                </li> -->
            <?php endif; ?>

            <?php if($logged_in_user->hasRole('teacher')): ?>
              <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'demo-requests-teacher' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.demo_requests_teacher')); ?>">
                        <i class="nav-icon icon-user"></i>
                        <span class="title">Demo Requests</span>
                    </a>
                </li>  
            <?php endif; ?>
            <?php if($logged_in_user->isAdmin()): ?>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'contact-requests' ? 'active' : ''); ?>"
                        href="/user/contact-requests">
                        <i class="nav-icon icon-envelope"></i>
                        <span class="title">Contact Requests</span>
                    </a>
                </li>
            <?php endif; ?>

            <!--   <?php if($logged_in_user->isAdmin()): ?>
<li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'resource' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.resource.index')); ?>">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">Resources</span>
                    </a>
                </li>
<?php endif; ?> -->
            <?php if($logged_in_user->isAdmin()): ?>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'notifications' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.notifications')); ?>">
                        <i class="nav-icon icon-envelope"></i>
                        <span class="title">Notifications</span>
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'trainings' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.homeVideo')); ?>">
                        <i class="nav-icon icon-envelope"></i>
                        <span class="title">Home Video</span>
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'trainings' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.trainings')); ?>">
                        <i class="nav-icon icon-envelope"></i>
                        <span class="title">Training</span>
                    </a>
                </li>
            <?php endif; ?>
            <!--  <?php if($logged_in_user->isAdmin()): ?>
<li class="nav-item ">
                    <a class="nav-link"
                       href="/user/assessment">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">Assessment</span>
                    </a>
                </li>
<?php endif; ?> -->


            <!--  <?php if($logged_in_user->isAdmin()): ?>
<li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'feedback-list' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.feedback-list')); ?>">
                        <i class="nav-icon icon-directions"></i>
                        <span class="title">FeedBack</span>
                    </a>
                </li>
<?php endif; ?> -->

            <?php if($logged_in_user->hasRole('teacher')): ?>
                <?php
                
                $unf = UserNotification::where('user_id', Auth::user()->id)
                    ->where('status', '0')
                    ->count();
                ?>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'notifications-info' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.teacher_notifications')); ?>">
                        <i class="nav-icon icon-envelope"></i>
                        <span class="title">Notifications <?php if($unf > 0): ?>
                                <span class="badge badge-danger"> <?php echo e($unf); ?></span>
                            <?php endif; ?>
                        </span>
                    </a>
                </li>


                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/reports*']), 'open')); ?>">
                    <a class="nav-link  <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="<?php echo e(route('admin.myclass')); ?>">
                        <i class="nav-icon icon-screen-desktop"></i>My Classes

                    </a>

                </li>
                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/calendar*']), 'open')); ?>">
                    <a class="nav-link  <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="<?php echo e(route('admin.myclass.calendar')); ?>">
                        <i class="nav-icon icon-calendar"></i>My Calendar

                    </a>

                </li>

            <?php endif; ?>

            <?php if($logged_in_user->hasRole('teacher')): ?>
                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/reports*']), 'open')); ?>">
                    <a class="nav-link  <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="<?php echo e(route('admin.availability')); ?>">
                        <i class="nav-icon icon-clock"></i>My Availability

                    </a>

                </li>
            <?php endif; ?>

            <?php if($logged_in_user->isAdmin()): ?>
                

                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/courses*', 'user/lessons*']), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="#">
                        <i class="nav-icon icon-puzzle"></i> <?php echo app('translator')->getFromJson('menus.backend.sidebar.courses.management'); ?>


                    </a>

                    <ul class="nav-dropdown-items">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('category_access')): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'categories' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.categories.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.categories.title'); ?></span>
                                </a>
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'batch' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.batch')); ?>">
                                    <span class="title">Batches</span>
                                </a>
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'boards' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.boards.index')); ?>">

                                    <span class="title">Boards</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('course_access')): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'courses' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.courses.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.courses.title'); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lesson_access')): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'content' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.content.index')); ?>">
                                    <span class="title">Course Content</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lesson_access')): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'lessons' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.lessons.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.lessons.title'); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <!--  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('test_access')): ?>
    <li class="nav-item ">
                                                                                                            <a class="nav-link <?php echo e($request->segment(2) == 'tests' ? 'active' : ''); ?>"
                                                                                                               href="<?php echo e(route('admin.tests.index')); ?>">
                                                                                                                <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.tests.title'); ?></span>
                                                                                                            </a>
                                                                                                        </li>
<?php endif; ?>


                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('question_access')): ?>
    <li class="nav-item">
                                                                                                            <a class="nav-link <?php echo e($request->segment(2) == 'questions' ? 'active' : ''); ?>"
                                                                                                               href="<?php echo e(route('admin.questions.index')); ?>">
                                                                                                                <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.questions.title'); ?></span>
                                                                                                            </a>
                                                                                                        </li>
<?php endif; ?> -->

                    </ul>
                </li>

                <?php if($logged_in_user->isAdmin()): ?>
                    <li class="nav-item nav-dropdown ">
                        <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                            href="#">
                            <i class="nav-icon icon-puzzle"></i> Notes


                        </a>

                        <ul class="nav-dropdown-items">


                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(1) == 'note-categories' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.note.category.list')); ?>">
                                    <span class="title">Categories</span>
                                </a>
                            </li>

                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(1) == 'notes' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.note.list')); ?>">
                                    <span class="title">Study Materials</span>
                                </a>
                            </li>

                        </ul>
                    </li>
                <?php endif; ?>


                <!--  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('bundle_access')): ?>
    <li class="nav-item ">
                                                                                                    <a class="nav-link <?php echo e($request->segment(2) == 'bundles' ? 'active' : ''); ?>"
                                                                                                       href="<?php echo e(route('admin.bundles.index')); ?>">
                                                                                                        <i class="nav-icon icon-layers"></i>
                                                                                                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.bundles.title'); ?></span>
                                                                                                    </a>
                                                                                                </li>
<?php endif; ?> -->
            <?php endif; ?>

            <?php if($logged_in_user->hasRole('teacher') || $logged_in_user->isAdmin()): ?>
                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/reports*']), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="#">
                        <i class="nav-icon icon-pie-chart"></i><?php echo app('translator')->getFromJson('menus.backend.sidebar.reports.title'); ?>

                    </a>
                    <ul class="nav-dropdown-items">
                        <?php if($logged_in_user->isAdmin()): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(1) == 'sales' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.reports.sales')); ?>">
                                    <?php echo app('translator')->getFromJson('menus.backend.sidebar.reports.sales'); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item ">
                            <a class="nav-link <?php echo e($request->segment(1) == 'students' ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.reports.students')); ?>">Coursewise Report
                            </a>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>


            <?php if($logged_in_user->isAdmin() || $logged_in_user->hasRole('teacher')): ?>
                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern('user/tests*', 'user/questions*'), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/log-viewer*'))); ?>"
                        href="#">
                        <i class="nav-icon icon-list"></i> Exam
                    </a>

                    <ul class="nav-dropdown-items">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e($request->segment(2) == 'tests' ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.tests.index')); ?>">
                                <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.tests.title'); ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e($request->segment(2) == 'questions' ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.questions.index')); ?>">
                                <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.questions.title'); ?></span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>



            <?php if($logged_in_user->isAdmin() || $logged_in_user->hasAnyPermission(['blog_access', 'page_access', 'reason_access'])): ?>
                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern(['user/contact', 'user/sponsors*', 'user/testimonials*', 'user/faqs*', 'user/footer*', 'user/blogs', 'user/sitemap*']), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/*'))); ?>"
                        href="#">
                        <i class="nav-icon icon-note"></i> <?php echo app('translator')->getFromJson('menus.backend.sidebar.site-management.title'); ?>
                    </a>

                    <ul class="nav-dropdown-items">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('page_access')): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'pages' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.pages.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.pages.title'); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('blog_access')): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'blogs' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.blogs.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.blogs.title'); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('blog_access')): ?>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'blog-categories' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.blogs-cat.index')); ?>">
                                    <span class="title">Blog Categories</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <!--  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reason_access')): ?>
    <li class="nav-item">
                                                                                                            <a class="nav-link <?php echo e($request->segment(2) == 'reasons' ? 'active' : ''); ?>"
                                                                                                               href="<?php echo e(route('admin.reasons.index')); ?>">
                                                                                                                <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.reasons.title'); ?></span>
                                                                                                            </a>
                                                                                                        </li>
<?php endif; ?> -->
                        <?php if($logged_in_user->isAdmin()): ?>
                            <!-- <li class="nav-item">
                                <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/menu-manager'))); ?>"
                                   href="<?php echo e(route('admin.menu-manager')); ?>"> <?php echo e(__('menus.backend.sidebar.menu-manager.title')); ?></a>
                            </li> -->


                            <li class="nav-item ">
                                <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/sliders*'))); ?>"
                                    href="<?php echo e(route('admin.sliders.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.hero-slider.title'); ?></span>
                                </a>
                            </li>
                            <!--   <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'sponsors' ? 'active' : ''); ?>"
                                   href="<?php echo e(route('admin.sponsors.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.sponsors.title'); ?></span>
                                </a>
                            </li> -->
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'testimonials' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.testimonials.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.testimonials.title'); ?></span>
                                </a>
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'achievement' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('admin.achievement.achievement')); ?>">
                                    <span class="title">Achievement</span>
                                </a>
                            </li>
                            <!-- <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'forums-category' ? 'active' : ''); ?>"
                                   href="<?php echo e(route('admin.forums-category.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.forums-category.title'); ?></span>
                                </a>
                            </li> -->
                            <!--  <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'faqs' ? 'active' : ''); ?>"
                                   href="<?php echo e(route('admin.faqs.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.faqs.title'); ?></span>
                                </a>
                            </li>  -->
                            <!--  <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'contact' ? 'active' : ''); ?>"
                                   href="<?php echo e(route('admin.contact-settings')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.contact.title'); ?></span>
                                </a>
                            </li> -->
                            <!--  <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'newsletter' ? 'active' : ''); ?>"
                                   href="<?php echo e(route('admin.newsletter-settings')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.newsletter-configuration.title'); ?></span>
                                </a>
                            </li> -->
                            <!-- <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'footer' ? 'active' : ''); ?>"
                                   href="<?php echo e(route('admin.footer-settings')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.footer.title'); ?></span>
                                </a>
                            </li> -->
                            <!-- <li class="nav-item ">
                                <a class="nav-link <?php echo e($request->segment(2) == 'sitemap' ? 'active' : ''); ?>"
                                   href="<?php echo e(route('admin.sitemap.index')); ?>">
                                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.sitemap.title'); ?></span>
                                </a>
                            </li> -->
                        <?php endif; ?>

                    </ul>


                </li>
            <?php else: ?>
                <!--  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('blog_access')): ?>
    <li class="nav-item ">
                                                                                                    <a class="nav-link <?php echo e($request->segment(2) == 'blogs' ? 'active' : ''); ?>"
                                                                                                       href="<?php echo e(route('admin.blogs.index')); ?>">
                                                                                                        <i class="nav-icon icon-note"></i>
                                                                                                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.blogs.title'); ?></span>
                                                                                                    </a>
                                                                                                </li>
<?php endif; ?> -->
                <!--  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reason_access')): ?>
    <li class="nav-item">
                                                                                                    <a class="nav-link <?php echo e($request->segment(2) == 'reasons' ? 'active' : ''); ?>"
                                                                                                       href="<?php echo e(route('admin.reasons.index')); ?>">
                                                                                                        <i class="nav-icon icon-layers"></i>
                                                                                                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.reasons.title'); ?></span>
                                                                                                    </a>
                                                                                                </li>
<?php endif; ?> -->
            <?php endif; ?>

            <!-- <li class="nav-item ">
                <a class="nav-link <?php echo e($request->segment(1) == 'messages' ? 'active' : ''); ?>"
                   href="<?php echo e(route('admin.messages')); ?>">
                    <i class="nav-icon icon-envelope-open"></i> <span
                            class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.messages.title'); ?></span>
                </a>
            </li> -->
            <!-- <?php if($logged_in_user->hasRole('student')): ?>
<li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'invoices' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.invoices.index')); ?>">
                        <i class="nav-icon icon-notebook"></i> <span
                                class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.invoices.title'); ?></span>
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'certificates' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.certificates.index')); ?>">
                        <i class="nav-icon icon-badge"></i> <span
                                class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.certificates.title'); ?></span>
                    </a>
                </li>
<?php endif; ?> -->
            <!--  <?php if($logged_in_user->hasRole('teacher')): ?>
<li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'reviews' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.reviews.index')); ?>">
                        <i class="nav-icon icon-speech"></i> <span
                                class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.reviews.title'); ?></span>
                    </a>
                </li>
<?php endif; ?> -->

            <?php if($logged_in_user->isAdmin()): ?>
                <!--  <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'contact-requests' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.contact-requests.index')); ?>">
                        <i class="nav-icon icon-envelope-letter"></i>
                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.contacts.title'); ?></span>
                    </a>
                </li> -->
                <!--   <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'affiliate' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.affiliate')); ?>">
                        <i class="nav-icon icon-envelope-letter"></i>
                        <span class="title">Affiliate</span>
                    </a>
                </li> -->
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'contact-requests' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.coupons.index')); ?>">
                        <i class="nav-icon icon-star"></i>
                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.coupons.title'); ?></span>
                    </a>
                </li>
                <!--  <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'contact-requests' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.tax.index')); ?>">
                        <i class="nav-icon icon-credit-card"></i>
                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.tax.title'); ?></span>
                    </a>
                </li> -->
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'contact-requests' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.payments.requests')); ?>">
                        <i class="nav-icon icon-people"></i>
                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.payments_requests.title'); ?></span>
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'teams' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.team.list')); ?>">
                        <i class="nav-icon icon-people"></i>
                        <span class="title">Teams</span>
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item ">
                <a class="nav-link <?php echo e($request->segment(1) == 'account' ? 'active' : ''); ?>"
                    href="<?php echo e(route('admin.account')); ?>">
                    <i class="nav-icon icon-key"></i>
                    <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.account.title'); ?></span>
                </a>
            </li>




            <?php if($logged_in_user->isAdmin()): ?>


                <!--  <li class="nav-title">
                    <?php echo app('translator')->getFromJson('menus.backend.sidebar.system'); ?>
                </li> -->

                <li class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern('admin/auth*'), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/auth*'))); ?>"
                        href="#">
                        <i class="nav-icon icon-user"></i> <?php echo app('translator')->getFromJson('menus.backend.access.title'); ?>

                        <?php if($pending_approval > 0): ?>
                            <span class="badge badge-danger"><?php echo e($pending_approval); ?></span>
                        <?php endif; ?>
                    </a>

                    <ul class="nav-dropdown-items">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/auth/user*'))); ?>"
                                href="<?php echo e(route('admin.auth.user.index')); ?>">
                                <?php echo app('translator')->getFromJson('labels.backend.access.users.management'); ?>

                                <?php if($pending_approval > 0): ?>
                                    <span class="badge badge-danger"><?php echo e($pending_approval); ?></span>
                                <?php endif; ?>
                            </a> 
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/auth/user*'))); ?>"
                                href="<?php echo e(route('admin.batch.course')); ?>">
                                User Course Managment

                            </a>
                        </li>


                        <!-- <li class="nav-item">
                            <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/auth/role*'))); ?>"
                               href="<?php echo e(route('admin.auth.role.index')); ?>">
                                <?php echo app('translator')->getFromJson('labels.backend.access.roles.management'); ?>
                            </a>
                        </li> -->
                    </ul>
                </li>


                <!--==================================================================-->
                <li class="divider"></li>

                <!-- <li class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern('admin/*'), 'open')); ?>">
                    <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/settings*'))); ?>"
                       href="#">
                        <i class="nav-icon icon-settings"></i> <?php echo app('translator')->getFromJson('menus.backend.sidebar.settings.title'); ?>
                    </a>

                    <ul class="nav-dropdown-items">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/settings'))); ?>"
                               href="<?php echo e(route('admin.general-settings')); ?>">
                                <?php echo app('translator')->getFromJson('menus.backend.sidebar.settings.general'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/log-viewer/logs*'))); ?>"
                               href="<?php echo e(route('admin.social-settings')); ?>">
                                <?php echo app('translator')->getFromJson('menus.backend.sidebar.settings.social-login'); ?>
                            </a>
                        </li>
                    </ul>
                </li> -->

                <li
                    class="nav-item nav-dropdown <?php echo e(active_class(Active::checkUriPattern('admin/log-viewer*'), 'open')); ?>">
                    <!-- <a class="nav-link nav-dropdown-toggle <?php echo e(active_class(Active::checkUriPattern('admin/log-viewer*'))); ?>"
                       href="#">
                        <i class="nav-icon icon-list"></i> <?php echo app('translator')->getFromJson('menus.backend.sidebar.debug-site.title'); ?>
                    </a> -->

                    <ul class="nav-dropdown-items">
                        <!-- <li class="nav-item">
                            <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/log-viewer'))); ?>"
                               href="<?php echo e(route('log-viewer::dashboard')); ?>">
                                <?php echo app('translator')->getFromJson('menus.backend.log-viewer.dashboard'); ?>
                            </a>
                        </li> -->
                        <!--<li class="nav-item">
                            <a class="nav-link <?php echo e(active_class(Active::checkUriPattern('admin/log-viewer/logs*'))); ?>"
                               href="<?php echo e(route('log-viewer::logs.list')); ?>">
                                <?php echo app('translator')->getFromJson('menus.backend.log-viewer.logs'); ?>
                            </a>
                        </li>-->
                    </ul>
                </li>

                <!--<li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'translation-manager' ? 'active' : ''); ?>"
                       href="<?php echo e(asset('user/translations')); ?>">
                        <i class="nav-icon icon-docs"></i>
                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.translations.title'); ?></span>
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'backup' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.backup')); ?>">
                        <i class="nav-icon icon-shield"></i>
                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.backup.title'); ?></span>
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(1) == 'update-theme' ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.update-theme')); ?>">
                        <i class="nav-icon icon-refresh"></i>
                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.update.title'); ?></span>
                    </a>
                </li>-->
            <?php endif; ?>

            <?php if($logged_in_user->hasRole('teacher')): ?>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'payments' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.payments')); ?>">
                        <i class="nav-icon icon-wallet"></i>
                        <span class="title"><?php echo app('translator')->getFromJson('menus.backend.sidebar.payments.title'); ?></span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if($logged_in_user->hasRole('teacher')): ?>
                <li class="nav-item ">
                    <a class="nav-link <?php echo e($request->segment(2) == 'training' ? 'active' : ''); ?>"
                        href="<?php echo e(route('admin.teacherTraining')); ?>">
                        <i class="nav-icon icon-user"></i>
                        <span class="title">Training</span>
                    </a>
                </li>
            <?php endif; ?>



            <?php if($logged_in_user->hasRole('teacher')): ?>
                <li class="nav-item ">
                    <a class="nav-link" href="/tutor-terms-and-conditions" target="_blank">
                        <i class="nav-icon icon-list"></i>
                        <span class="title">Terms & Conditions</span>
                    </a>
                </li>
            <?php endif; ?>





        </ul>
    </nav>

    <button class="sidebar-minimizer brand-minimizer" type="button"></button>
</div><!--sidebar-->
