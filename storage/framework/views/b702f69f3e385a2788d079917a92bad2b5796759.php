<?php $__env->startSection('title', __('Boards').' | '.app_name()); ?>

<?php $__env->startSection('content'); ?>

    <div class="card">
        <div class="card-header">

            <h3 class="page-title d-inline">Boards</h3>
            <div class="float-right">
                <a href="<?php echo e(route('admin.boards.create')); ?>"
                   class="btn btn-success"><?php echo app('translator')->getFromJson('strings.backend.general.app_add_new'); ?></a>
            </div>

        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        
                        <table id="myTable"
                               class="table table-bordered table-striped">
                            <thead>
                            <tr>

                                <th><?php echo app('translator')->getFromJson('labels.general.sr_no'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.categories.fields.name'); ?></th>
                                <th><?php echo app('translator')->getFromJson('labels.backend.categories.fields.slug'); ?></th>
                                <th><?php echo app('translator')->getFromJson('strings.backend.general.actions'); ?></th>
                            </tr>
                            </thead>
                            <?php
                            $sl = 1;
                            ?>
                                <?php $__currentLoopData = $boards_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $boards): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($sl++); ?></td>
                                    <td><?php echo e($boards->name); ?></td>
                                    <td><?php echo e($boards->slug); ?></td>
                                    <td>
                                      <a href="<?php echo e(route('admin.boards.edit',['id' => $boards->id])); ?>" class="btn btn-xs btn-info mb-1">
                                        <i class="icon-pencil"></i>
                                      </a>
                                      <a href="<?php echo e(route('admin.boards_delete',['id' => $boards->id])); ?>" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-xs btn-danger mb-1">
                                        <i class="fa fa-trash"></i>
                                      </a>
                                      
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
         
            $('#myTable').DataTable({
               
                iDisplayLength: 10,
                                
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [1, 2, 3, 5]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [1, 2, 3, 5]
                        }
                    },
                    'colvis'
                ],
                

                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                },
                language: {
                    url: "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/<?php echo e($locale_full_name); ?>.json",
                    buttons: {
                        colvis: '<?php echo e(trans("datatable.colvis")); ?>',
                        pdf: '<?php echo e(trans("datatable.pdf")); ?>',
                        csv: '<?php echo e(trans("datatable.csv")); ?>',
                    }
                }
            });
           


            $(document).on('click', '.delete_warning', function () {
                const link = $(this);
                const cancel = (link.attr('data-trans-button-cancel')) ? link.attr('data-trans-button-cancel') : 'Cancel';

                const title = (link.attr('data-trans-title')) ? link.attr('data-trans-title') : "<?php echo e(trans('labels.backend.categories.not_allowed')); ?>";

                swal({
                    title: title,
                    icon: 'error',
                    showCancelButton: true,
                    cancelButtonText: cancel,
                    type: 'info'
                })
            });


        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>