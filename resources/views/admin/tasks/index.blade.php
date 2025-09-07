@extends('layouts.admin.app')

@section('page-title', 'Tasks')

@section('css-code')
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-tasks"></i> {{ ucfirst('Tasks') }}
                        <a href="{{ route('tasks.create') }}" class="float-right mb-0 ml-1 btn btn-primary">
                            Add New Task
                        </a>
                        <form class="float-right mb-0 form-inline" action="javascript:;" novalidate>
                            <div class="mb-0 form-group">
                                <div class="controls">
                                    <div class="input-group">

                                      
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-body">
                        <table style="width: 100% !important" class="table table-responsive-lg table-striped table-bordered"
                            id="tasks-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModel" tabindex="-1" role="dialog" aria-labelledby="deleteModel" aria-hidden="true"
        style="display: none;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Confirm Delete') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="" id="delete_form">
                    <input type="hidden" name="_method" value="delete">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <p>{{ __('Are you sure you want to delete this task?') }}</p>
                        <p>{{ __('Deleting this task cannot be undone.') }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-warning">{{ __('Delete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js-code')
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Handle delete button click
            $(document).on('click', '.deleteRecord', function() {
                var id = $(this).data("id");
                var url = '{{ route('tasks.destroy', ':id') }}';
                url = url.replace(':id', id);
                $('#delete_form').attr('action', url);
            });



            // $('#tasks-table').DataTable({
            //     processing: true,
            //     serverSide: true,
            //     dom: 'lfrtip', // 👈 removed the B
            //     ajax: {
            //         url: '{{ route('tasks.index') }}',
            //         data: function(d) {
            //             d.search = $("#search").val();
            //         }
            //     },
            //     columns: [{
            //             data: 'title',
            //             name: 'title'
            //         },
            //         {
            //             data: 'description',
            //             name: 'description'
            //         },
            //         {
            //             data: 'status',
            //             name: 'status'
            //         },
            //         {
            //             data: 'created_at',
            //             name: 'created_at'
            //         },
            //         {
            //             data: 'actions',
            //             name: 'actions'
            //         }
            //     ],
            //     columnDefs: [{
            //             targets: 0,
            //             className: "text-left col-3"
            //         },
            //         {
            //             targets: 1,
            //             className: "text-left col-4"
            //         },

            //         {
            //             targets: 4,
            //             className: "text-center col-md-2"
            //         },
            //         {
            //             targets: '_all',
            //             className: "text-center"
            //         },
            //     ]
            // });

            $('#tasks-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('tasks.index') }}",
                columns: [{
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ],
                columnDefs: [{
                        targets: 0,
                        className: "text-left col-3"
                    },
                    {
                        targets: 1,
                        className: "text-left col-4"
                    },

                    {
                        targets: 4,
                        className: "text-center col-md-2"
                    },
                    {
                        targets: '_all',
                        className: "text-center"
                    },
                ],
                language: {
                    emptyTable: "No tasks found" // <-- message if table empty
                }
            });



            $('#search_btn').click(function(e) {
                e.preventDefault();
                $('#tasks-table').DataTable().draw(true);
            });
        });
    </script>

    <script>
        $(document).on('click', '.status-option', function(e) {
            e.preventDefault();

            var taskId = $(this).data('id');
            var status = $(this).data('status');
            var button = $(this).closest('.dropdown').find('button');


            if (status === 'Completed') {
                button.removeClass('bg-warning text-dark').addClass('bg-success text-white');
            } else {
                button.removeClass('bg-success text-white').addClass('bg-warning text-dark');
            }
            button.text(status);


            $.ajax({
                url: '/tasks/' + taskId + '/status',
                type: "PATCH",
                data: {
                    _token: "{{ csrf_token() }}",
                    status: status
                },
                success: function(response) {
                    toastr.success('Task status updated to ' + status, '', {
                        timeOut: 1500,
                        progressBar: true,
                    });

                    let dropdown = $('#status-dropdown-' + taskId);
                    if (status === 'Completed') {
                        dropdown.removeClass('bg-warning').addClass('bg-success');
                    } else {
                        dropdown.removeClass('bg-success').addClass('bg-warning');
                    }
                },
                error: function() {
                    toastr.error('Failed to update status', '', {
                        timeOut: 1500,
                        progressBar: true,
                    });
                }
            });
        });
    </script>



@stop
