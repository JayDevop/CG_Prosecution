@extends('admin.layouts.stateDashboardLayout')
@section('title', $title)

@section('styles')
<link rel="stylesheet" href="{{ asset('admin-assets/css/jquery.dataTables.min.css')}}">
<link rel="stylesheet" href="{{ asset('admin-assets/css/buttons.dataTables.min.css')}}">
<style>
  .table-light{ --vz-table-color:#fff; --vz-table-bg:#12285f; }
  .filter-label{font-weight:600;color:#012a53}
  .thumb { width: 70px; height: 48px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
  /* Modal UI */
  .view-label{font-weight:600;color:#012a53;font-size:.95rem}
  .view-input{background:#f8fafc;border:1px solid #e5e7eb;border-radius:8px;padding:.5rem .75rem}
  .gallery-grid{display:flex;flex-wrap:wrap;gap:10px}
  .gallery-grid img{width:120px;height:90px;object-fit:cover;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.08)}
  .cover-big{max-height:240px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.1)}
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

      <!-- Filter -->
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header align-items-center d-flex">
              <h4 class="card-title mb-0 flex-grow-1">Filter Events</h4>
            </div>
            <div class="card-body">
              <form id="filterForm">
                @csrf
                <div class="row gy-2 align-items-end">
                  <div class="col-xxl-3 col-md-6">
                    <label class="form-label filter-label">Event Code</label>
                    <input type="text" class="form-control" id="filter_event_code" placeholder="EVT000123">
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
                <h5 class="card-title mb-1 mb-md-0">Events List</h5>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive table-card mt-3 mb-1">
                <table class="table dt-responsive nowrap table-striped align-middle table-bordered" id="eventsTable" style="border-collapse: collapse!important; width:100%;">
                  <thead class="table-light">
                    <tr>
                      <th>SN</th>
                      <th>Code</th>
                      <th>Title (Eng)</th>
                      <th>Title (हिंदी)</th>
                      <th>Description (Eng)</th>
                      <th>Description (हिंदी)</th>
                      <th>Created</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                </table>
                <div class="noresult" style="display:none">
                  <div class="text-center">
                    <h5 class="mt-2">No Result Found</h5>
                    <p class="text-muted mb-0">Try adjusting your filters.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="eventViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Event Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="x"></button>
      </div>
      <div class="modal-body">
        <div class="container-fluid">

          <div class="row g-3 mb-2">
            <div class="col-md-6">
              <label class="view-label">Event Code</label>
              <input type="text" id="v_event_code" class="form-control view-input" readonly>
            </div>
            <div class="col-md-6">
              <label class="view-label">Created</label>
              <input type="text" id="v_created_at" class="form-control view-input" readonly>
            </div>
            <div class="col-md-6">
              <label class="view-label">Title (English)</label>
              <input type="text" id="v_title_en" class="form-control view-input" readonly>
            </div>
            <div class="col-md-6">
              <label class="view-label">Title (हिंदी)</label>
              <input type="text" id="v_title_hi" class="form-control view-input" readonly>
            </div>
            <div class="col-md-12">
              <label class="view-label">Description (English)</label>
              <textarea id="v_desc_en" class="form-control view-input" rows="5" readonly></textarea>
            </div>
            <div class="col-md-12">
              <label class="view-label">विवरण (Hindi)</label>
              <textarea id="v_desc_hi" class="form-control view-input" rows="5" readonly></textarea>
            </div>
          </div>

          <hr>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="view-label d-block mb-2">Cover Photo</label>
              <div id="v_cover_wrap">
                <span class="badge bg-secondary">No Cover</span>
              </div>
            </div>
            <div class="col-md-6">
              <label class="view-label d-block mb-2">PDF</label>
              <div id="v_pdf_wrap">
                <span class="badge bg-secondary">No PDF</span>
              </div>
            </div>
            <div class="col-md-12">
              <label class="view-label d-block mb-2">Additional Photos</label>
              <div id="v_gallery" class="gallery-grid">
                <em class="text-muted">No images</em>
              </div>
            </div>
          </div>

        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('admin-assets/js/jquery.dataTables.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/dataTables.buttons.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/buttons.html5.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/buttons.print.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/jszip.min.js')}}"></script>
<script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>

<script>
(function(){
  const csrf = '{{ csrf_token() }}';

  const table = $('#eventsTable').DataTable({
    serverSide: true,
    processing: true,
    responsive: true,
    dom: 'Bfrtip',
    buttons: [
      { extend: 'excelHtml5', text: 'Export to Excel', className: 'btn btn-success',
        exportOptions: { columns: [0,1,2,3,4,5,6] }
       }
    ],
    pageLength: 10,
    ajax: {
      url: "{{ route('event.eventListData') }}",
      type: 'POST',
      data: function(d){
        d._token     = csrf;
        d.event_code = $('#filter_event_code').val();
      }
    },
    columns: [
      { data: 'sn', orderable: false, searchable: false },
      { data: 'event_code', name: 'e.event_code' },
      { data: 'event_title_en', name: 'e.event_title_en' },
      { data: 'event_title_hi', name: 'e.event_title_hi' },
      { data: 'event_description_en', name: 'e.event_description_en',
      visible: false, orderable:false, searchable:false },
      { data: 'event_description_hi', name: 'e.event_description_hi',
      visible: false, orderable:false, searchable:false },
      { data: 'created_at', name: 'e.created_at' },
      { data: null, orderable:false, searchable:false, render: function(row){
          const viewBtn = '<button class="btn btn-sm btn-primary me-1 btn-view" data-id="'+row.id+'">View</button>';
          const toggleBtn = '<button class="btn btn-sm btn-danger btn-toggle-del" data-id="'+row.id+'">Delete</button>';
          return viewBtn + toggleBtn;
        }
      }
    ],
    order: [[6, 'desc']]
  });

  // Filter submit/reset
  $('#filterForm').on('submit', function(e){ e.preventDefault(); table.ajax.reload(); });
  $('#btnReset').on('click', function(){ $('#filter_event_code').val(''); table.ajax.reload(); });

  // View details -> populate modal fields/preview
  $(document).on('click', '.btn-view', function(){
    const id = $(this).data('id');
    $.get("{{ url('event/events') }}/"+id, function(resp){
      if (!resp || resp.status !== true) {
        Swal.fire({icon:'error', title:'Failed', text: (resp && resp.message) || 'Unable to fetch details.'});
        return;
      }
      const e = resp.event || {};
      const f = resp.files || {};

      // Fill inputs (read-only)
      $('#v_event_code').val(e.event_code || '');
      $('#v_created_at').val(e.created_at || '');
      $('#v_title_en').val(e.event_title_en || '');
      $('#v_title_hi').val(e.event_title_hi || '');
      $('#v_desc_en').val((e.event_description_en||'').replace(/<[^>]+>/g,'').trim());
      $('#v_desc_hi').val((e.event_description_hi||'').replace(/<[^>]+>/g,'').trim());

      // Cover
      const coverWrap = $('#v_cover_wrap').empty();
      if (f.cover) {
        coverWrap.append('<img src="'+f.cover+'" class="img-fluid cover-big" alt="Cover">');
      } else {
        coverWrap.append('<span class="badge bg-secondary">No Cover</span>');
      }

      // PDF
      const pdfWrap = $('#v_pdf_wrap').empty();
      if (f.pdf) {
        pdfWrap.append(
          '<a class="btn btn-sm btn-info me-2" target="_blank" href="'+f.pdf+'">Open PDF</a>' +
          '<a class="btn btn-sm btn-outline-primary" href="'+f.pdf+'" download>Download PDF</a>'
        );
      } else {
        pdfWrap.append('<span class="badge bg-secondary">No PDF</span>');
      }

      // Gallery
      const gal = $('#v_gallery').empty();
      if ((f.gallery||[]).length) {
        (f.gallery||[]).forEach(u => {
          gal.append('<img src="'+u+'" alt="Gallery">');
        });
      } else {
        gal.append('<em class="text-muted">No images</em>');
      }

      const modal = new bootstrap.Modal(document.getElementById('eventViewModal'));
      modal.show();
    }).fail(function(){
      Swal.fire({icon:'error', title:'Failed', text:'Network error.'});
    });
  });

  // Toggle delete/restore
  $(document).on('click', '.btn-toggle-del', function(){
    const id = $(this).data('id');
    Swal.fire({
      title: 'Confirm Action',
      text: 'Do you really want to change the delete of this event?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, proceed'
    }).then((res)=>{
      if (!res.isConfirmed) return;
      $.post("{{ url('event/events') }}/"+id+"/toggle-delete", {_token: csrf}, function(resp){
        if (resp && resp.status) {
          Swal.fire({icon:'success', title:'Done', text: resp.message}).then(()=> table.ajax.reload(null,false));
        } else {
          Swal.fire({icon:'error', title:'Failed', text: (resp && resp.message) || 'Could not update.'});
        }
      }).fail(function(){
        Swal.fire({icon:'error', title:'Failed', text:'Something went wrong.'});
      });
    });
  });
})();
</script>
@endsection
