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
                  <h4 class="mb-sm-0">प्रपत्र - "अ" </h4>
               </div>
            </div>
         </div>

         <form method="POST" action="{{ route('hundred.HundredDaysActionForm') }}">
            {{-- @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif --}}

            {{-- Display Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @csrf
         <div class="row">
            <div class="col-lg-12">
               <div class="card">
                  <div class="card-header align-items-center d-flex">
                     <h4 class="card-title mb-0 flex-grow-1">Select Department ( विभाग चुने )</h4>
                  </div>
                  <!-- end card header -->
                  <div class="card-body">
                     <div class="row gy-4">

                        <div class="col-xxl-6 col-md-6">
                           <div>
                              <label for="valueInput" class="form-label">Select Department ( विभाग चुने ) <span class="redastrick">*</span></label>
                               <select class="form-select mb-3" name="department_id" id="department_id" required>
                                <option selected="" disabled>Select Department </option>
                                @foreach ($deptList as $dept)
                                    <option value="{{ $dept->department_id }}">{{ $dept->department_name_en }} ({{ $dept->department_name_hi }})</option>
                                @endforeach
                            </select>
                           </div>
                        </div>

                     <!--end row-->
                  </div>
               </div>
            </div>
            <div class="card">
               <div class="card-header align-items-center d-flex">
                  <h4 class="card-title mb-0 flex-grow-1">प्रपत्र - अ </h4>
               </div>
               <!-- end card header -->
               <div class="card-body">
                  <div class="row gy-4">
                     <div class="col-xxl-6 col-md-6">
                        <div>
                            <label for="sudhar_vivran" class="form-label">Details of procedural reforms ( प्रक्रियात्मक सुधारो का विवरण ) <span class="redastrick">*</span></label>
                            <textarea class="form-control" name="sudhar_vivran" id="sudhar_vivran" rows="3" required></textarea>
                        </div>
                     </div>
                     <div class="col-xxl-6 col-md-6">
                        <div>
                            <label for="purv_chalit_prakriya" class="form-label">Pre-Existing Procedure ( पूर्व प्रचलित प्रक्रिया ) <span class="redastrick">*</span></label>
                            <textarea class="form-control" name="purv_chalit_prakriya" id="purv_chalit_prakriya" rows="3" required></textarea>
                        </div>
                     </div>
                     <div class="col-xxl-6 col-md-6">
                        <div>
                            <label for="sudhar_se_labh" class="form-label">Benefits of Reforms ( सुधारो से हुए लाभ ) <span class="redastrick">*</span></label>
                            <textarea class="form-control" name="sudhar_se_labh" id="sudhar_se_labh" rows="3" required></textarea>
                        </div>
                     </div>



                     <div class="col-xxl-6 col-md-6">
                        <div>
                            <label for="remark" class="form-label">Remarks ( रिमार्क ) <span class="redastrick">*</span></label>
                            <textarea class="form-control" name="remark" id="remark" rows="3" required></textarea>
                        </div>
                     </div>
                  </div>
                  <div class="align-items-center mt-4" style="text-align: center;">
                     <button type="reset" class="btn btn-light">Reset</button>
                    <button type="submit" class="btn btn-success">Submit</button>
                  </div>
                  <!--end row-->
               </div>
            </div>
         </div>
         </div>
         </form>
      <!--end col-->
   </div>
</div>
@endsection

@section('scripts')
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'OK'
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: '{{ session('error') }}',
        confirmButtonColor: '#d33',
        confirmButtonText: 'OK'
    });
</script>
@endif
<script src="{{ asset('admin-assets/lottiefiles/lottie.min.js')}}"></script>
<script>

    lottie.loadAnimation({
      container: document.getElementById('lottie-loader'), // the dom element
      renderer: 'svg', // recommended: 'svg' or 'canvas'
      loop: true,
      autoplay: true,
      path: '{{ asset('admin-assets/lottiefiles/desktop_loader.json') }}' // path to your animation JSON file
    });
</script>
@endsection
