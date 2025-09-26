@extends('admin.layouts.adminLayout')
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
                  <h4 class="mb-sm-0">Popular Services</h4>
               </div>
            </div>
         </div>
         <style>

         </style>

        <div class="row">
            <form method="POST" action=" {{ isset($popularService) ? route('serv.updatePopularService', encrypt($popularService->dep_pop_service_id)) : route('serv.savePopularService') }}">
                @csrf
                @if(isset($popularService))
                    @method('PUT')
                @endif
                <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Select Department</h4>
                    </div>
                    <!-- end card header -->
                    <div class="card-body">
                        <div class="row gy-4">

                            <div class="col-xxl-3 col-md-6">
                            <div>
                                <label for="valueInput" class="form-label">विभाग चुनें <span class="redastrick">*</span></label>
                                <select class="form-select mb-3" aria-label="Default select example" id="service_department_id" name="service_department_id">
                                    <option selected="" disabled>विभाग चुनें</option>
                                    @if(!empty($masterDepartment) && isset($masterDepartment))
                                        @foreach($masterDepartment as $row)
                                            <option value="{{ $row->department_id }}" {{ (isset($popularService) && $popularService->service_department_id == $row->department_id) ? 'selected' : '' }}>
                                                {{ $row->department_name_en }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                    @error('service_department_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                            </div>
                            </div>

                        <!--end row-->
                    </div>
                </div>
                    </div>
                    <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Popular Services</h4>
                    </div>
                    <!-- end card header -->
                    <div class="card-body">
                        <div class="row gy-4">
                            <div class="col-xxl-3 col-md-6">
                                <div>
                                <label for="scheme_name_hi" class="form-label">योजना का नाम <small>(हिंदी में)</small><span class="redastrick">*</span></label>
                                <input type="text" class="form-control" id="scheme_name_hi" name="scheme_name_hi" value="{{ old('scheme_name_hi', $popularService->scheme_name_hi ?? '') }}" required>
                                @error('scheme_name_hi')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-3 col-md-6">
                                <div>
                                <label for="scheme_name_en" class="form-label">योजना का नाम <small>(in English)</small><span class="redastrick">*</span></label>
                                {{-- <input type="text" class="form-control" id="scheme_name_en" placeholder="Scheme Name" name="scheme_name_en" required> --}}
                                <input type="text" class="form-control" id="scheme_name_en" name="scheme_name_en" value="{{ old('scheme_name_en', $popularService->scheme_name_en ?? '') }}" required>
                                @error('scheme_name_en')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-3 col-md-6">
                                <div>
                                <label for="scheme_status" class="form-label">ऑनलाइन/ऑफलाइन <span class="redastrick">*</span></label>
                                <select class="form-select mb-3" aria-label="Default select example" id="scheme_status" name="scheme_status">
                                    <option value="" selected disabled>चुनें </option>
                                    <option value="online" {{ (old('scheme_status', $popularService->scheme_status ?? '') == 'online') ? 'selected' : '' }}>Online</option>
                                    <option value="offline" {{ (old('scheme_status', $popularService->scheme_status ?? '') == 'offline') ? 'selected' : '' }}>Offline</option>
                                </select>
                                @error('scheme_status')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-3 col-md-6" id="divPortalStatus">
                                <div>
                                <label  for="is_url_active" class="form-label">पोर्टल की स्थिति </label>
                                <select class="form-select mb-3" aria-label="Default select example" name="is_url_active" id="is_url_active">
                                    <option value="" selected disabled>चुनें </option>
                                    {{-- <option value="Y">Active</option>
                                    <option value="N">Inactive</option> --}}
                                    <option value="Y" {{ (old('is_url_active', $popularService->is_url_active ?? '') == 'Y') ? 'selected' : '' }}>सक्रिय (Active)</option>
                                    <option value="N" {{ (old('is_url_active', $popularService->is_url_active ?? '') == 'N') ? 'selected' : '' }}> निष्क्रिय (Inactive)</option>
                                </select>
                                @error('is_url_active')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-4 col-md-6" id="divActiveDate">
                                <div>
                                <label for="date_for_active" class="form-label">कब तक सक्रिय कर लिया जायेगा?</label>
                                {{-- <input type="date" class="form-control" id="date_for_active" name="date_for_active" placeholder="mention the date"> --}}
                                <input type="date" class="form-control" name="date_for_active" value="{{ old('date_for_active', $popularService->date_for_active ?? '') }}">
                                @error('date_for_active')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-4 col-md-6" id="divOnlineDate">
                                <div>
                                <label for="start_online_date" class="form-label">यदि सेवा ऑफलाइन है तो कब तक ऑनलाइन प्रारंभ कर दिया जायेगा? </label>
                                <input type="date" class="form-control" id="start_online_date" name="start_online_date" value="{{ old('start_online_date', $popularService->start_online_date ?? '') }}" placeholder="mention the date">
                                @error('start_online_date')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-3 col-md-6" id="divPortalLocation">
                                <div>
                                <label for="nodalDEpt" class="form-label">किस पोर्टल पर उपलब्ध है?</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="portal_location" value="ed" {{ (old('portal_location', $popularService->portal_location ?? '') == 'ed') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexRadioDefault1">
                                    e-Dist.
                                    </label>
                                </div>
                                <div class="form-check">
                                    {{-- <input class="form-check-input" type="radio" name="portal_location" id="flexRadioDefault2" value="de"> --}}
                                    <input class="form-check-input" type="radio" name="portal_location" value="de" {{ (old('portal_location', $popularService->portal_location ?? '') == 'de') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexRadioDefault2">
                                    Departmental
                                    </label>
                                </div>
                                @error('portal_location')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-4 col-md-6" id="divPortalName">
                                <div>
                                <label for="portalAvl" class="form-label">नाम तथा URL बताएं </label>
                                <input type="text" class="form-control" id="portal_name" name="portal_name" placeholder="Enter Name" value="{{ old('portal_name', $popularService->portal_name ?? '') }}"><br>
                                <input type="url" class="form-control" id="portal_url" name="portal_url" placeholder="Enter Url" value="{{ old('portal_url', $popularService->portal_url ?? '') }}">
                                @error('portal_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xxl-4 col-md-6">
                                <div>
                                <label for="remarks" class="form-label">रिमार्क </label>
                                <textarea class="form-control" aria-label="With textarea" id="remarks" name="remarks" placeholder="Remarks" rows="3">{{ old('remarks', $popularService->remark ?? '') }}</textarea>
                                @error('remarks')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="align-items-center mt-4" style="text-align: center;">
                            <button type="reset" class="btn btn-light btn-label previestab" data-previous="v-pills-bill-info-tab"><i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset </button> &nbsp;&nbsp;&nbsp;&nbsp;
                            <button type="submit" class="btn btn-success btn-label right ms-auto nexttab nexttab" data-nexttab="v-pills-payment-tab"><i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>
                            {{ isset($popularService) ? 'Update' : 'Submit' }}</button>
                        </div>
                        <!--end row-->
                    </div>
                    </div>
                </div>
            </form>
        </div>

      <!--end col-->
   </div>
</div>
<!-- container-fluid -->
</div>
@endsection
@section('scripts')

<script>
    $(document).ready(function () {
        // Get values from server for edit mode or use old() from validation
        const status = @json(old('scheme_status', $popularService->scheme_status ?? ''));
        const isActive = @json(old('is_url_active', $popularService->is_url_active ?? ''));

        // Reset visibility
        $('#divPortalStatus').hide();
        $('#divOnlineDate').hide();
        $('#divPortalLocation').hide();
        $('#divPortalName').hide();
        $('#divActiveDate').hide();

        // Initial display based on values (Edit mode or old input)
        if (status === 'online') {
            $('#divPortalStatus').show();
            $('#divPortalLocation').show();
            $('#divPortalName').show();
        } else if (status === 'offline') {
            $('#divOnlineDate').show();
        }

        if (isActive === 'N') {
            $('#divActiveDate').show();
        }

        // On scheme status change
        $('#scheme_status').on('change', function () {
            const status = $(this).val();

            $('#is_url_active').val('');
            $('#divActiveDate').hide();
            $('#start_online_date').val('');
            $('#date_for_active').val('');
            $('input[name="portal_location"]').prop('checked', false);
            $('#portal_name').val('');
            $('#portal_url').val('');

            if (status === 'online')
            {
                $('#divPortalStatus').show();
                $('#divPortalLocation').show();
                $('#divPortalName').show();
                $('#divOnlineDate').hide();

                $('#start_online_date').val('');
            }
            else if (status === 'offline')
            {
                $('#divPortalStatus').hide();
                $('#divPortalLocation').hide();
                $('#divPortalName').hide();
                $('#divOnlineDate').show();

                $('#is_url_active').val('');
                $('#date_for_active').val('');
                $('input[name="portal_location"]').prop('checked', false);
                $('#portal_name').val('');
                $('#portal_url').val('');
            }
            else
            {
                $('#divPortalStatus').hide();
                $('#divPortalLocation').hide();
                $('#divPortalName').hide();
                $('#divOnlineDate').hide();

                $('#is_url_active').val('');
                $('#date_for_active').val('');
                $('#start_online_date').val('');
                $('input[name="portal_location"]').prop('checked', false);
                $('#portal_name').val('');
                $('#portal_url').val('');
            }
        });

        // On portal status change
        $('#is_url_active').on('change', function () {
             // Reset dependent fields
            $('#date_for_active').val('');
            $('input[name="portal_location"]').prop('checked', false);
            $('#portal_name').val('');
            $('#portal_url').val('');

            if ($(this).val() === 'N') {
                $('#divActiveDate').show();
            } else {
                $('#divActiveDate').hide();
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
