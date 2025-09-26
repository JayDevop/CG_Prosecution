@extends('admin.layouts.stateDashboardLayout')
@section('title', $title)

@section('styles')
<link rel="stylesheet" href="{{ asset('admin-assets/css/jquery.dataTables.min.css')}}">
<link rel="stylesheet" href="{{ asset('admin-assets/css/buttons.dataTables.min.css')}}">
<style>
  .table-light{ --vz-table-color:#fff; --vz-table-bg:#12285f; }
  .filter-label{font-weight:600;color:#012a53}
</style>
@endsection

@section('content')
<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ $title }}</h4>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header align-items-center d-flex">
              <h4 class="card-title mb-0 flex-grow-1">Filter Participation</h4>
            </div>
            <div class="card-body">
              <form id="filterForm">
                @csrf
                <div class="row gy-2 align-items-end">
                  <div class="col-xxl-3 col-md-6">
                    <label class="form-label filter-label">Participation Code</label>
                    <input type="text" class="form-control" id="filter_participation_code" placeholder="PRT000123">
                  </div>
                  <div class="col-xxl-3 col-md-6">
                    <label class="form-label filter-label">Email</label>
                    <input type="text" class="form-control" id="filter_email" placeholder="user@example.com">
                  </div>
                  <div class="col-xxl-3 col-md-6">
                    <label class="form-label filter-label">Mobile</label>
                    <input type="text" class="form-control" id="filter_mobile" placeholder="98765xxxxx">
                  </div>
                  <div class="col-xxl-3 col-md-6 text-center">
                    <button type="reset" class="btn btn-light me-2" id="btnReset">Reset</button>
                    <button type="submit" class="btn btn-success">Filter</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header">
              <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <h5 class="card-title mb-1 mb-md-0">Participation List</h5>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive table-card mt-3 mb-1">
                <table class="table dt-responsive nowrap table-striped align-middle table-bordered"
                       id="participationTable"
                       style="border-collapse: collapse!important; width:100%;">
                  <thead class="table-light">
                    <tr>
                      <th>SN</th>
                      <th>Participation Code</th>
                      <th>Full Name</th>
                      <th>Email</th>
                      <th>Mobile</th>
                      <th>Address</th>
                      <th>Message</th>
                      <th>Created</th>
                    </tr>
                  </thead>
                </table>
                <div class="noresult" style="display:none">
                  <div class="text-center">
                    <h5 class="mt-2">No Result Found</h5>
                    <p class="text-muted mb-0">Try adjusting your filters.</p>
                  </div>
                </div>
              </div> <!-- /table -->
            </div>
          </div>
        </div>
      </div>

    </div><!-- container -->
  </div><!-- page-content -->
</div><!-- main-content -->
@endsection

@section('scripts')
<script src="{{ asset('admin-assets/js/jquery.dataTables.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/dataTables.buttons.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/buttons.html5.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/buttons.print.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/jszip.min.js')}}"></script>

<script>
(function(){
  const csrf = '{{ csrf_token() }}';

  const table = $('#participationTable').DataTable({
    serverSide: true,
    processing: true,
    responsive: true,
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'excelHtml5',
        text: 'Export to Excel',
        className: 'btn btn-success',
        exportOptions: { columns: [0,1,2,3,4,5,6,7] }
      }
    ],
    pageLength: 10,
    ajax: {
      url: "{{ route('participation.listData') }}",
      type: 'POST',
      data: function(d){
        d._token = csrf;
        d.participation_code = $('#filter_participation_code').val();
        d.email = $('#filter_email').val();
        d.mobile = $('#filter_mobile').val();
      }
    },
    columns: [
      { data: 'sn', orderable:false, searchable:false },
      { data: 'participation_code', name: 'p.participation_code' },
      { data: 'full_name', name: 'p.full_name' },
      { data: 'email', name: 'p.email' },
      { data: 'mobile', name: 'p.mobile' },
      { data: 'address', name: 'p.address', orderable:false, searchable:false },
      { data: 'message', name: 'p.message', orderable:false, searchable:false },
      { data: 'created_at', name: 'p.created_at' }
    ],
    order: [[7, 'desc']]
  });

  // Filter submit/reset
  $('#filterForm').on('submit', function(e){ e.preventDefault(); table.ajax.reload(); });
  $('#btnReset').on('click', function(){
    $('#filter_participation_code').val('');
    $('#filter_email').val('');
    $('#filter_mobile').val('');
    table.ajax.reload();
  });
})();
</script>
@endsection
