@extends('admin.layouts.stateDashboardLayout')
{{-- @section('title', 'Dashboard') --}}
@section('styles')

@endsection


@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">उपयोगकर्ता पंजीयन रिपोर्ट</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">उपयोगकर्ता पंजीयन रिपोर्ट </h4>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="listjs-table" id="customerList">
                                <div class="d-flex justify-content-start mb-2 ps-3">
                                    <!-- The export button will appear here automatically via DataTables -->
                                </div>

                                <div>

                                    <table class="table align-middle table table-bordered" id="regTable" style="border-collapse: collapse!important;">
                                        {{-- <span>Users List - {{ ucfirst(str_replace('_', ' ', $filterType)) }}</span> --}}
                                        <thead  class="table-light">
                                            <tr>
                                                <th class="text-center">S.No.</th>
                                                <th class="text-center">User Code</th>
                                                <th class="text-center">Email</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">Password Changed</th>
                                                <th class="sort" data-sort="date" style="width: 15%;">First Login Done</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">Profile Completed</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">Reset Password</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(count($users))
                                            @foreach($users as $index => $user)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="text-center">{{ $user->user_code }}</td>
                                                    <td class="text-center">{{ $user->email }}</td>
                                                    <td class="text-center">{{ $user->password_changed }}</td>
                                                    <td class="text-center">{{ $user->first_login_done }}
                                                        @if ($user->first_login_done == 'हाँ')
                                                        <br>
                                                        <span class="badge text-bg-warning">{{ $user->first_login_datetime }}</span>
                                                    @endif
                                                    </td>
                                                    <td class="text-center">{{ $user->profile_completed }}
                                                        @if ($user->profile_completed == 'हाँ')
                                                        <br>
                                                        <span class="badge text-bg-warning">{{ $user->profile_complete_datetime }}</span>
                                                    @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if($user->password_changed == 'हाँ')
                                                            <button class="btn btn-sm btn-warning reset-password" data-id="{{ $user->user_id }}">
                                                                🔄 Reset
                                                            </button>
                                                        @else
                                                            <span class="badge text-bg-primary">प्रथम लॉग नहीं हुआ है</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="8" class="text-center">No users found.</td>
                                            </tr>
                                        @endif
                                        </tbody>
                                    </table>
                                    <!-- Modal -->

                                    <div class="noresult" style="display: none">
                                        <div class="text-center">
                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                colors="primary:#121331,secondary:#08a88a"
                                                style="width:75px;height:75px"></lord-icon>
                                            <h5 class="mt-2">Sorry! No Result Found</h5>
                                            <p class="text-muted mb-0">We've searched more than 150+ Orders We did not
                                                find any orders for you search.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->

            <!--  Large modal example -->

            <!-- /.modal -->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

</div>

@endsection


@section('scripts')
{{-- <script src="{{ asset('admin-assets/libs/list.js/list.min.js')}}"></script>
<script src="{{ asset('admin-assets/libs/list.pagination.js/list.pagination.min.js')}}"></script>
<!-- listjs init -->
<script src="{{ asset('admin-assets/js/pages/listjs.init.js')}}"></script> --}}
<!-- Sweet Alerts js -->
<script src="{{ asset('admin-assets/js/sweetalert2.js')}}"></script>
<!-- DataTables CSS -->
<link rel="stylesheet" href="{{ asset('admin-assets/css/jquery.dataTables.min.css')}}">
<link rel="stylesheet" href="{{ asset('admin-assets/css/buttons.dataTables.min.css')}}">

<!-- jQuery and DataTables JS -->

<script src="{{ asset('admin-assets/js/jquery.dataTables.min.js')}}"></script>

<!-- DataTables Buttons -->
<script src="{{ asset('admin-assets/js/dataTables.buttons.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/buttons.html5.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/buttons.print.min.js')}}"></script>

<!-- JSZip for Excel export -->
<script src="{{ asset('admin-assets/js/jszip.min.js')}}"></script>
<script>
    $(document).ready(function () {
        $('#regTable').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: 'Export to Excel',
                    className: 'btn btn-success ml-3',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ],
            responsive: true,
            // pageLength: 10
        });
    });
$(document).on('click', '.reset-password', function () {
    const userId = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: "You are about to reset this user's password.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, reset it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('user.resetPassword') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    user_id: userId
                },
                success: function (response) {
                    if (response.status) {
                        Swal.fire({
                            title: 'Success!',
                            html: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error'
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Something went wrong. Please try again.',
                        icon: 'error'
                    });
                }
            });
        }
    });
});


</script>
@endsection
