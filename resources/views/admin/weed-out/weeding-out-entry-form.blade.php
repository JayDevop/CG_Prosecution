@extends($layout)
{{-- @extends('admin.layouts.adminLayout') --}}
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
                  <h4 class="mb-sm-0">Weeding Out of Records</h4>
               </div>
            </div>
         </div>
         <style>

         </style>

        <div class="row">
            <form method="POST" action="{{ isset($weedRecord) ? route('weed.updateWeedingOut', encrypt($weedRecord->dept_weed_out_id)) : route('weed.saveWeedingOutRecords') }}">
                @csrf
                @if(isset($weedRecord))
                    @method('PUT')
                @endif
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Select Department</h4>
                        </div>
                        <div class="card-body">
                            <div class="row gy-4">

                            @if(session('user_level_id') == '6' || session('user_level_id') == '3')
                                <div class="col-xxl-3 col-md-6">
                                    <label for="department_id" class="form-label">विभाग चुनें <span class="redastrick">*</span></label>
                                    <select class="form-select mb-3" id="department_id" name="department_id" style="background-color: #e9ecef; pointer-events: none;opacity: 1; " >
                                        <option value="" disabled>--- विभाग चुनें ---</option>
                                        @if(!empty($masterDepartment))
                                            @foreach($masterDepartment as $row)
                                                <option value="{{ $row->department_id }}" {{ (isset($weedRecord) && $weedRecord->weedout_department_id == $row->department_id) ? 'selected' : '' }}>
                                                    {{ $row->department_name_hi }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('department_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif
                            
                            @if(session('user_level_id') == '5')
                                <div class="col-xxl-3 col-md-6">
                                    <label for="district_id" class="form-label">जिला चुनें <span class="redastrick">*</span></label>
                                    <select class="form-select mb-3" id="district_id" name="district_id" >
                                        <option value=""  disabled>--- जिला चुनें ---</option>
                                        @if(!empty($masterDistrict))
                                            @foreach($masterDistrict as $row)
                                                <option value="{{ $row->district_lgd_code }}" {{ (isset($weedRecord) && $weedRecord->district_id == $row->district_lgd_code) ? 'selected' : '' }}>
                                                    {{ $row->district_name_hi }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('district_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif

                            </div>
                        </div>
                    </div>

                    <!-- Weeding Out of Records Section -->
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Weeding Out of Records</h4>
                        </div>
                        <div class="card-body">
                            <div class="row gy-4">
                                {{-- <div class="col-xxl-3 col-md-6">
                                    <label for="lab_name" class="form-label">Name of the Lab <span class="redastrick">*</span></label>
                                    <input type="text" class="form-control" name="lab_name" id="lab_name" value="{{ old('lab_name', $weedRecord->lab_id ?? '') }}" required >
                                    
                                    @error('lab_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div> --}}

                                <div class="col-xxl-3 col-md-6">
                                    <label for="upto_date" class="form-label">Upto Date <span class="redastrick">*</span></label>
                                    <input class="form-control" type="date" name="upto_date" id="upto_date" value="{{ old('upto_date', $weedRecord->upto_date ?? '') }}" required>
                                    @error('upto_date')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row gy-4 mt-3">
                                <div class="col-xxl-3 col-md-6">
                                    <label for="division_name_hi" class="form-label">शाखा का नाम <span class="redastrick">*</span></label>
                                    <input type="text" class="form-control" id="division_name_hi" name="division_name_hi" value="{{ old('division_name_hi', $weedRecord->division_name ?? '') }}" required>
                                    @error('division_name_hi')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-xxl-3 col-md-6">
                                    <label for="file_count" class="form-label">छंटाई की गई फाइलों/दस्तावेजों की संख्या <span class="redastrick">*</span></label>
                                    <input type="number" class="form-control" id="file_count" name="file_count" value="{{ old('file_count', $weedRecord->file_count ?? '') }}" required>
                                    @error('file_count')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-xxl-3 col-md-6">
                                    <label for="scrap_quantity" class="form-label">निराकृत किए गये फाइलों/दस्तावेजों की मात्रा <span class="redastrick">*</span></label>
                                    <!-- <input type="number" class="form-control" id="scrap_quantity" name="scrap_quantity" value="{{ old('scrap_quantity', $weedRecord->scrap_quantity ?? '') }}" required> -->
                                    <input type="text" class="form-control" id="scrap_quantity" name="scrap_quantity" value="{{ old('scrap_quantity', $weedRecord->scrap_quantity ?? '') }}" required>
                                    @error('scrap_quantity')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-xxl-3 col-md-6">
                                    <label for="space_cleared" class="form-label">छंटाई/निपटान के फलस्वरूप खाली हुई जगह <span class="redastrick">*</span></label>
                                    <input type="text" class="form-control" id="space_cleared" name="space_cleared" value="{{ old('space_cleared', $weedRecord->space_cleared ?? '') }}" required>
                                    @error('space_cleared')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @if(session('user_level_id') == '6' || session('user_level_id') == '5')

                            <div class="align-items-center mt-4" style="text-align: center;">
                                <button type="reset" class="btn btn-light btn-label previestab" data-previous="v-pills-bill-info-tab">
                                    <i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset
                                </button>
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                <button type="submit" class="btn btn-success btn-label right ms-auto nexttab" data-nexttab="v-pills-payment-tab">
                                    <i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>
                                    {{ isset($weedRecord) ? 'Update' : 'Submit' }}
                                </button>
                            </div>
                            @endif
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
