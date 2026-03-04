@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.css" />

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">{{ __('All Orders Dashboard') }}</div>

                    <div class="card-body">
                        @if (!empty($messages))
                            <div class="alert alert-success">
                                {{ $messages }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @elseif(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <a href="{{ route('order', ['export' => 'csv']) }}" class="btn btn-success btn-sm">Export
                            CSV</a>
                        <a href="{{ route('order', ['export' => 'pdf']) }}" class="btn btn-danger btn-sm">Export
                            PDF</a>
                        <div class ="table-responsive">
                            <table class="table table-bordered datatable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Status</th>
                                        <th>Paid</th>
                                        <th>PayType</th>
                                        <th>Outstanding</th>
                                        <th>Owner</th>
                                        <th>Created Date</th>
                                        <th>Updated</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            const table = $('.datatable').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: '{{ route('order') }}'
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'price',
                        name: 'price'
                    },
                    {
                        data: 'quantity',
                        name: 'quantity'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'paid',
                        name: 'paid'
                    },
                    {
                        data: 'paytype',
                        name: 'paytype'
                    },
                    {
                        data: 'outstanding',
                        name: 'outstanding'
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'updated_by',
                        name: 'updated_by'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            /*          
                    $('table').on('click', '.delete-order', function() {
                        const orderId = $(this).data('id');

                        if (orderId && confirm(`Are you sure you want to delete order "${orderId}"?`)) {
                            $.ajax({
                                url: `/order/delete/${orderId}`,
                                method: 'DELETE',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                },
                                success: function(response) {
                                    if (response.status === 'success') {
                                        table.ajax.reload(null,
                                            false); // reload table without resetting pagination
                                    } else {
                                        alert(response.message);
                                    }
                                },
                                error: function() {
                                    alert('Something went wrong!');
                                }
                            });
                        }
                    });

                    const editableColumns = [5, 6, 7, 8]; // Assuming column 2 = price, 3 = end_date
                    let currentEditableRow = null;

                    // Click handler for edit button
                    $('table').on('click', '.edit-order', function() {
                        const orderId = $(this).data('id');
                        const currentRow = $(this).closest('tr');

                        if (currentEditableRow && currentEditableRow !== currentRow) {
                            resetEditableRow(currentEditableRow);
                        }

                        makeEditableRow(currentRow);

                        currentEditableRow = currentRow;

                        // Replace last cell content with Update/Delete buttons
                        currentRow.find('td:last').html(`
        <button class="btn btn-primary btn-sm btn-update" data-id="${orderId}">Update</button>
        <button class="btn btn-danger btn-sm delete-order" data-id="${orderId}">Delete</button>
    `);
                    });

                    function makeEditableRow(currentRow) {
                        currentRow.find('td').each(function(index) {
                            const currentCell = $(this);
                            const currentText = currentCell.text().trim();

                            if (editableColumns.includes(index)) {
                                currentCell.html(
                                    `<input type="text" class="form-control editable-input" value="${currentText}"/>`
                                );
                            }
                        });
                    }

                    function resetEditableRow(currentEditableRow) {
                        currentEditableRow.find('td').each(function(index) {
                            const currentCell = $(this);

                            if (editableColumns.includes(index)) {
                                const currentValue = currentCell.find('input').val();
                                currentCell.html(`${currentValue}`);
                            }
                        });

                        const foodName = currentEditableRow.find('.btn-update').data('id'); // support both classes
                        currentEditableRow.find('td:last').html(`
        <button class="btn btn-success btn-sm edit-food" data-id="${foodName}">Edit</button>
        <button class="btn btn-danger btn-sm delete-food" data-id="${foodName}">Delete</button>
    `);
                    }

                    $('table').on('click', '.btn-update', function() {
                        const foodName = $(this).data('id');
                        const currentRow = $(this).closest('tr');
                        const updatedFoodData = {};

                        currentRow.find('td').each(function(index) {
                            if (editableColumns.includes(index)) {
                                const inputValue = $(this).find('input').val();
                                if (index === 2) updatedFoodData.price = inputValue;
                                if (index === 3) updatedFoodData.end_date = inputValue;
                            }
                        });

                        $.ajax({
                            url: '{{ route('food.update') }}',
                            type: 'PUT',
                            data: {
                                name: foodName,
                                price: updatedFoodData.price,
                                end_date: updatedFoodData.end_date,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.status === 'success') {
                                    alert('Food updated successfully!');
                                    $('.datatable').DataTable().ajax.reload(null, false);
                                } else {
                                    alert(response.message || 'Update failed.');
                                }
                            },
                            error: function(response) {
                                alert('An error occurred while updating the food.');
                            }
                        });
                    });
        */
        });
        $(document).on('click', '.edit-order', function() {
            let url = $(this).data('url');
            // Load modal or redirect
            window.location.href = url;
        });
    </script>
@endsection
