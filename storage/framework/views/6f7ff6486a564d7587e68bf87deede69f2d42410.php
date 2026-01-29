<?php $__env->startSection('title', __('Boards').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Students</h3>
            

        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
<div class="d-block">
                            <ul class="list-inline">
                                <li class="list-inline-item">
                                    <a href="/user/students" style="">All</a>
                                </li>
                                |
                                <li class="list-inline-item">
                                    <a href="/user/students?show_deleted=1" style="font-weight: 700">Trash</a>
                                </li>
                            </ul>
                        </div>
<div class="float-right mb-2">
    <select class="form-control form-select" id="studentType" name="type" style="width: 130px;display: inline-block;margin-left: 20px;">

    <option value="all" <?php if(request('type') == 'all'): ?> selected <?php endif; ?>>All</option>
    <option value="active" <?php if(request('type') == 'active'): ?> selected <?php endif; ?>>Active</option>
    <option value="non-active" <?php if(request('type') == 'non-active'): ?> selected <?php endif; ?>>Non Active</option>
    
</select>
</div>
                        <table id="myTable"
                               class="table table-bordered table-striped ">
                            <thead>
                            <tr>

                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                <th>Image</th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.contacts.fields.name'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.contacts.fields.email'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.contacts.fields.phone'); ?></th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                           <?php
                            $sl = 1;
                            ?>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($sl++); ?></td>
                                    <td><img src= "<?php echo e($student->picture); ?>"   onerror="this.src='/profile-user.png'" style="height:35px;width:35px;border-radius: 50%;" /></td>
                                    <td><?php echo e($student->name); ?></td>
                                    <td><?php echo e($student->email); ?></td>
                                    <td><?php echo e($student->phone); ?></td>
                                    <td>
                                        <label class="switch switch-lg switch-3d switch-primary">
<input onclick="window.location='<?php echo e(route('admin.students.updatestatus', ['id'=>$student->id])); ?>'" name="student_active" class="switch-input" type="checkbox" value="<?php echo e($student->id); ?>" id="<?php echo e($student->id); ?>" data-id="<?php echo e($student->id); ?>" <?php echo e($student->active ? 'checked' : ''); ?>>
                                            <span class="switch-label"></span><span class="switch-handle"></span>
                                        </label>
                                    </td>
                                    <td>

                                        <?php if(!request('show_deleted')): ?>

                                        <a href="/user/student-show/<?php echo e($student->id); ?>" class="btn btn-xs btn-primary mb-1"><i class="icon-eye"></i></a>
                                        <a href="/user/student-edit/<?php echo e($student->id); ?>" class="btn btn-xs btn-primary mb-1"><i class="icon-pencil"></i></a>

                                      <a href="/user/student-delete/<?php echo e($student->id); ?>" onclick="return confirm('Are you sure you want to delete Student?');" class="btn btn-xs btn-danger mb-1">
                                        <i class="fa fa-trash"></i>
                                      </a>

                                      <a href="<?php echo e(route('admin.student_batch_list', ['id' => $student->id])); ?>" class="btn btn-outline-warning mb-1 ml-1">Batch</a>
                                      <a href="<?php echo e(route('admin.students.orders', ['id' => $student->id])); ?>" class="btn btn-outline-info mb-1 ml-1">Orders</a>

                                      <?php else: ?>
<a href="/user/student-recover/<?php echo e($student->id); ?>" class="btn btn-xs btn-primary mb-1">Recover</a>

                                      <?php endif; ?>
                                      
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <tbody>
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

            $(document).on("change","#studentType",function(){

var type = $(this).val();

window.location.href = "?type="+type;


});
           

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