@extends('admin.layouts.adminLayout')
{{-- @section('title', 'Dashboard') --}}
@section('styles')
@endsection

@section('scripts')
<script src="{{ asset('admin-assets/js/pages/listjs.init.js')}}"></script>
<!-- Sweet Alerts js -->
<script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
<script>
    $(document).ready(function () {
       $('#presentation').on('change', function () {
          const allowedExtensions = ['pdf', 'png', 'doc', 'jpg'];
          const maxSize = 2 * 1024 * 1024; // 2 MB in bytes
          const file = this.files[0];

          if (file) {
                const fileExtension = file.name.split('.').pop().toLowerCase();
                const fileSize = file.size;

                // Check file extension
                if (!allowedExtensions.includes(fileExtension)) {
                   Swal.fire({
                      icon: 'Warning',
                      title: 'Warning!',
                      text: 'Invalid file type. Allowed types: .pdf, .png, .doc, .jpg',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'OK'
                   });
                   $(this).val('');
                   return;
                }

                // Check file size
                if (fileSize > maxSize) {
                   Swal.fire({
                      icon: 'Warning',
                      title: 'Warning!',
                      text: 'File size exceeds 2 MB limit.',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'OK'
                   });
                   $(this).val('');
                   return;
                }
          }
       });
       $('#other_docs').on('change', function () {
          const allowedExtensions = ['pdf', 'png', 'doc', 'jpg'];
          const maxSize = 2 * 1024 * 1024; // 2 MB in bytes
          const file = this.files[0];

          if (file) {
                const fileExtension = file.name.split('.').pop().toLowerCase();
                const fileSize = file.size;

                // Check file extension
                if (!allowedExtensions.includes(fileExtension)) {
                   Swal.fire({
                      icon: 'Warning',
                      title: 'Warning!',
                      text: 'Invalid file type. Allowed types: .pdf, .png, .doc, .jpg',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'OK'
                   });
                   $(this).val('');
                   return;
                }

                // Check file size
                if (fileSize > maxSize) {
                   Swal.fire({
                      icon: 'Warning',
                      title: 'Warning!',
                      text: 'File size exceeds 2 MB limit.',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'OK'
                   });
                   $(this).val('');
                   return;
                }
          }
       });
    });
</script>

@if (session('status') === 'success')
<script>
    Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: '{{ session("statusMsg") }}',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'OK'
    });
</script>
@elseif (session('status') === 'danger')
<script>
    Swal.fire({
          icon: 'danger',
          title: 'Error!',
          text: '{{ session("statusMsg") }}',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'OK'
    });
</script>
@endif
@endsection

<style>
    .redastrick {
        color: red;
    }

    #infoDiv,
    #infoDiv1,
    #infoDiv2,
    #infoDiv3 {
        display: none;
    }
</style>
@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Transfer Form</h4>
                    </div>
                </div>
            </div>


            
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Transfer Form</h4>

                        </div><!-- end card header -->
                        <div class="card-body">
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            {{-- @if(session('status'))
                            <div class="alert alert-{{session('status')}} alert-dismissible fade show" role="alert">
                                {{ session('statusMsg') }}
                            </div>
                            @endif --}}
                            <form action="{{ route('admin.saveInnovation') }}" method="post"
                                enctype="multipart/form-data">
                                <div class="row gy-4">
                                    @csrf
                                    <div class="col-xxl-4 col-md-6">
                                        <div>
                                            <label for="valueInput" class="form-label">District <span
                                                    class="redastrick">*</span><br><code><br></code></label>
                                            <select id="district" name="district" class="form-select mb-3"
                                                aria-label="Default select example" required>
                                                <option value="" selected>All Districts</option>
                                                @if(!empty($masterDistrict) && isset($masterDistrict))
                                                @foreach($masterDistrict as $row)
                                                <option value="{{ $row->district_lgd_code }}">{{ $row->district_name_en
                                                    }}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                            @error('district')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <div>
                                            <p class="fw-medium">As per State vide order No ई 1-01/2025/एक-2 डीटी dt.
                                                19.04.2025, Charge Note Handed Over ? <span class="redastrick">*</span>
                                            </p>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="radio" name="charge_note"
                                                    value="Y" id="flexRadioDefault7" onclick="toggleDiv3(false)">
                                                <label class="form-check-label" for="flexRadioDefault7">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="charge_note"
                                                    value="N" id="flexRadioDefault8" onclick="toggleDiv3(true)">
                                                <label class="form-check-label" for="flexRadioDefault8">
                                                    No
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="charge_note"
                                                    value="NA" id="flexRadioDefault9" checked=""
                                                    onclick="toggleDiv3(false)">
                                                <label class="form-check-label" for="flexRadioDefault9">
                                                    Not Applicable
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-md-6">
                                        <div style="text-align: center;">
                                            <label for="remark" class="form-label"><br><br><br><br></label>
                                            <button class="btn btn-sm btn-success edit-item-btn" data-bs-toggle="modal"
                                                data-bs-target=".bs-example-modal-lg"
                                                style="margin-top: 10px; background: #12285f;padding: 5px 10px;border-radius: 8px;color: #fff8f8 !important;">View
                                                Transfer Order</button>
                                            <!-- <a href="{{ asset('admin-assets/docs/transfer.pdf')}}" target="_blank" for="input-group-dropdown-showcode" class="form-label text-muted" style="background: #12285f;padding: 5px 10px;border-radius: 8px;color: #fff8f8 !important;">View Transfer Order</a> -->
                                        </div>
                                    </div>
                                    <div class="col-xxl-12 col-md-6" id="infoDiv3">
                                        <div>
                                            <label for="remark" class="form-label">Remarks (if
                                                No)<br><code>(Character cap: 5000.)</code></label>
                                            <textarea class="form-control" aria-label="With textarea"
                                                placeholder="Remarks (if No)" name="remark" id="remark"
                                                rows="3"></textarea>
                                        </div>
                                    </div>



                                </div>
                                <div class="align-items-center mt-4" style="text-align: center;">
                                    <button type="reset" class="btn btn-light btn-label previestab"
                                        data-previous="v-pills-bill-info-tab"><i
                                            class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset
                                    </button> &nbsp;&nbsp;&nbsp;&nbsp;
                                    <button type="submit"
                                        class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                        data-nexttab="v-pills-payment-tab"><i
                                            class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit</button>
                                </div>
                                <!--end row-->
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            <!--end col-->
        </div>
        <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myLargeModalLabel">Order No. ई 1-01/2025/एक-2 डीटी dt. 19.04.2025
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="min-height: 450px;">
                        <embed src="{{ asset('admin-assets/docs/transfer.pdf')}}" height="700" width="750">
                        <!-- <a class="iframeLink" href="{{ asset('admin-assets/docs/transfer.pdf')}}"> User guide </a> -->
                        <!-- <iframe src="{{ asset('admin-assets/docs/transfer.pdf')}}" width="800" height="600"> -->
                    </div>
                    <!-- <div class="modal-footer">
                      <a href="javascript:void(0);" class="btn btn-link link-success fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                      <button type="button" class="btn btn-primary ">Save changes</button>
                      </div> -->
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
    </div>
    <!-- container-fluid -->
</div>
<!-- End Page-content -->

</div>
@endsection
