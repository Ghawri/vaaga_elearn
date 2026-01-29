<?php $__env->startSection('title', __('labels.backend.teachers.title').' | '.app_name()); ?>
<?php $__env->startPush('after-styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/colors/switch.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">
                <h3 class="page-title d-inline">Tutor</h3>
           <!--  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('course_create')): ?>
                <div class="float-right">
                    <a href="<?php echo e(route('admin.teachers.create')); ?>"
                       class="btn btn-success"><?php echo app('translator')->getFromJson('strings.backend.general.app_add_new'); ?></a>

                </div>
            <?php endif; ?> -->
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <div class="d-block">
                            <ul class="list-inline">
                                <li class="list-inline-item">
                                    <a href="<?php echo e(route('admin.teachers.index')); ?>"
                                       style="<?php echo e(request('show_deleted') == 1 ? '' : 'font-weight: 700'); ?>"><?php echo e(trans('labels.general.all')); ?></a>
                                </li>
                                |
                                <li class="list-inline-item">
                                    <a href="<?php echo e(route('admin.teachers.index')); ?>?show_deleted=1"
                                       style="<?php echo e(request('show_deleted') == 1 ? 'font-weight: 700' : ''); ?>"><?php echo e(trans('labels.general.trash')); ?></a>
                                </li>
                            </ul>
                        </div>
                        <div class="float-right mb-2">
    <select class="form-control form-select" id="teacherType" name="type" style="width: 130px;display: inline-block;margin-left: 20px;">

    <option value="all" <?php if(request('type') == 'all'): ?> selected <?php endif; ?>>All</option>
    <option value="active" <?php if(request('type') == 'active'): ?> selected <?php endif; ?>>Active</option>
    <option value="non-active" <?php if(request('type') == 'non-active'): ?> selected <?php endif; ?>>Non Active</option>
    
</select>
</div>


                        <table id="myTable"
                               class="table table-bordered table-striped <?php if(auth()->user()->isAdmin()): ?> <?php if( request('show_deleted') != 1 ): ?> dt-select <?php endif; ?> <?php endif; ?>">
                            <thead>
                            <tr>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('category_delete')): ?>
                                    <?php if( request('show_deleted') != 1 ): ?>
                                        <th style="text-align:center;"><input type="checkbox" class="mass"
                                                                              id="select-all"/>
                                        </th><?php endif; ?>
                                <?php endif; ?>

                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                <th>Image</th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.teachers.fields.first_name'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.teachers.fields.last_name'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.teachers.fields.email'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.teachers.fields.status'); ?></th>
                                <th>Is Star</th>
                                <th>Rating</th>
                             
                                <th>Subject Teach</th>
                                <?php if( request('show_deleted') == 1 ): ?>
                                    <th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
                                <?php else: ?>
                                    <th>&nbsp; <?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
                                <?php endif; ?>
                            </tr>
                            </thead>

                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- model -->
    <div class="modal fade" id="exampleVerticallycenteredModal" tabindex="-1" aria-hidden="true">
                 <div class="modal-dialog modal-dialog-centered">
                     <div class="modal-content">
                         <form method="POST" enctype="multipart/form-data" action="">
                             <?php echo e(csrf_field()); ?>

                             <div class="modal-header">
                                 <h5 class="modal-title">Upload Document</h5>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                             </div>
                             <div class="modal-body">
                                 <div class="mb-3">

                                     <label class="form-label">Image</label>
                                     <input type="file" class="form-control" name="image" accept="image/*">
                                 </div>
                             </div>
                             <div class="modal-footer">
                             <button type="button" class="btn btn-primary">Save</button>
                             <button type="button" class="btn btn-primary">Cancle</button>
                             </div>
                         </form>
                     </div>
                 </div>
             </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('after-scripts'); ?>
    <script>

        $(document).ready(function () {
            var route = '<?php echo e(route('admin.teachers.get_data')); ?>?type=<?php echo e($type); ?>';

            <?php if(request('show_deleted') == 1): ?>
                route = '<?php echo e(route('admin.teachers.get_data',['show_deleted' => 1])); ?>';
            <?php endif; ?>

            $(document).on("change","#teacherType",function(){

var type = $(this).val();

window.location.href = "?type="+type;


});

            $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4, 5 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2, 3, 4, 5 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
                        <?php if(request('show_deleted') != 1): ?>
                    {
                        "data": function (data) {
                            return '<input type="checkbox" class="single" name="id[]" value="' + data.id + '" />';
                        }, "orderable": false, "searchable": false, "name": "id"
                    },
                        <?php endif; ?>
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "image", name: 'image'},
                    {data: "first_name", name: 'first_name'},
                    {data: "last_name", name: 'last_name'},
                    {data: "email", name: 'email'},
                    {data: "status", name: 'status'},
                    {data: "is_star", name: 'is_star'},
                    {data: "star_rating", name: 'star_rating'},
                    {data: "subject_teach", name: 'subject_teach'},
                    {data: "actions", name: 'actions'}
                ],
                <?php if(request('show_deleted') != 1): ?>
                columnDefs: [
                    {"width": "5%", "targets": 0},
                    {"className": "text-center", "targets": [0]}
                ],
                <?php endif; ?>

                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                },
                language:{
                    url : "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo e($locale_full_name); ?>.json",
                    buttons :{
                        colvis : '<?php echo e(trans("datatable.colvis")); ?>',
                        pdf : '<?php echo e(trans("datatable.pdf")); ?>',
                        csv : '<?php echo e(trans("datatable.csv")); ?>',
                    }
                }
            });
            <?php if(auth()->user()->isAdmin()): ?>
            $('.actions').html('<a href="' + '<?php echo e(route('admin.teachers.mass_destroy')); ?>' + '" class="btn btn-xs btn-danger js-delete-selected" style="margin-top:0.755em;margin-left: 20px;">Delete selected</a>');
            <?php endif; ?>
        });
        $(document).on('click', '.switch-input-r', function (e) {
            var id = $(this).data('id');
            $.ajax({
                type: "POST",
                url: "<?php echo e(route('admin.teachers.status')); ?>",
                data: {
                    _token:'<?php echo e(csrf_token()); ?>',
                    id: id,
                     type:'r'
                },
            }).done(function() {
                var table = $('#myTable').DataTable();
                table.ajax.reload();
            });
        })
        $(document).on('click', '.switch-input-s', function (e) {
            var id = $(this).data('id');
            $.ajax({
                type: "POST",
                url: "<?php echo e(route('admin.teachers.status')); ?>",
                data: {
                    _token:'<?php echo e(csrf_token()); ?>',
                    id: id,
                    type:'s'
                },
            }).done(function() {
                var table = $('#myTable').DataTable();
                table.ajax.reload();
            });
        });

        $(document).on("change",".cstar",function(){
              var id = $(this).data('id');
              var star = $(this).val();
            $.ajax({
                type: "POST",
                url: "<?php echo e(route('admin.teachers.status')); ?>",
                data: {
                    _token:'<?php echo e(csrf_token()); ?>',
                    id: id,
                    star: star,
                    type:'cstar'
                },
            }).done(function() {
                var table = $('#myTable').DataTable();
                table.ajax.reload();
            });
        })

    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>