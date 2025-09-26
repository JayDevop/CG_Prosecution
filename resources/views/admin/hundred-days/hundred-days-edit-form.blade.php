@extends('admin.layouts.adminLayout')
{{-- @section('title', 'Dashboard') --}}
<meta name="csrf-token" content="{{ csrf_token() }}">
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
                            <h4 class="mb-sm-0">प्रपत्र - "ब" सुधार फॉर्म</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <form>
                        @csrf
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
                                                <label for="valueInput" class="form-label">Select Department ( विभाग चुने )
                                                    <span class="redastrick">*</span></label>
                                                <select class="form-select" name="department_id" id="department_id"
                                                    required>
                                                    <option disabled>Select Department</option>
                                                    @foreach ($deptList as $dept)
                                                        <option value="{{ $dept->department_id }}"
                                                            {{ $entry->department_id == $dept->department_id ? 'selected' : '' }}>
                                                            {{ $dept->department_name_en }}
                                                            ({{ $dept->department_name_hi }})
                                                        </option>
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
                                    <h4 class="card-title mb-0 flex-grow-1">प्रपत्र - "ब"</h4>
                                </div>
                                <!-- end card header -->
                                <div class="card-body">
                                    <input type="hidden" id="entry_id" value="{{ $entry->challenge_ltr_b_id }}">
                                    <div class="row gy-4">
                                        <div class="col-xxl-6 col-md-4">
                                            <div>
                                                <label for="primInitiative" class="form-label">Primary Initiative ( प्राथमिक
                                                    पहल ) <span class="redastrick">*</span></label>
                                                <textarea class="form-control" aria-label="With textarea" id="primInitiative" name="primInitiative"
                                                    placeholder="Primary Initiative" rows="3" required>
                            {{ $entry->prathmik_pahal ?? '' }}
                           </textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-4">
                                            <div>
                                                <label for="primInitiative" class="form-label">Objective ( उद्देश्य ) <span
                                                        class="redastrick">*</span></label>
                                                <textarea class="form-control" aria-label="With textarea" id="objective" name="objective"
                                                    placeholder="Objective" rows="3" required>
                            {{ $entry->udeshya ?? '' }}
                           </textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-4">
                                            <div>
                                                <label for="offcrRemark" class="form-label">Remark ( रिमार्क ) <span
                                                        class="redastrick">*</span></label>
                                                <textarea class="form-control" aria-label="With textarea" id="offcrRemark" name="offcrRemark"
                                                    placeholder="Detailed description" rows="3" width="100" required>
                            {{ $entry->remark ?? '' }}
                           </textarea>
                                            </div>
                                        </div>
                                        <div class="live-preview">
                                            <div class="table-responsive">
                                                <table
                                                    class="table table-bordered border-secondary table-nowrap align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Detailed description of the departmental <br>
                                                                processes to be followed for the initiative (in sequence)
                                                                <br> ( पहल हेतु अपनाई जाने वाली विभागीय <br> प्रक्रियाओ का
                                                                विस्तृत विवरण [क्रमबद्ध] )
                                                            </th>
                                                            <th scope="col">Time limit for <br>each process <br> (
                                                                प्रत्येक प्रक्रिया हेतु समय-सीमा )</th>
                                                            <th scope="col">Details of the officer responsible<br> for
                                                                each process <br>( प्रत्येक प्रक्रिया हेतु जवाबदार अधिकारी
                                                                का विवरण )</th>
                                                            <th scope="col">Add / Remove <br>( जोड़े / हटाये )</th>
                                                        </tr>
                                                    </thead>

                                                     <tbody id="dynamicRows">
        <!-- Existing rows will be appended here -->
        @foreach ($activities as $activity)
        <tr>
            <td><textarea class="form-control" name="deptProcesses[]">{{ $activity->pahal_hetu_prakriya }}</textarea></td>
            <td><input type="text" class="form-control" name="timeLimit[]" value="{{ $activity->prakriya_hetu_time_limit }}"></td>
            <td>
                <input type="text" class="form-control" name="offcrName[]" value="{{ $activity->officer_name }}"><br>
                <input type="text" class="form-control" name="offcrDesg[]" value="{{ $activity->officer_designation }}"><br>
                <input type="text" class="form-control" name="offcrMobile[]" value="{{ $activity->officer_mobile }}">
            </td>
            <td><a href="#" class="deleteRow"><span class="badge bg-danger">Delete</span></a></td>
        </tr>
        @endforeach
    </tbody>

    <!-- Input Row -->
    <tbody>
        <tr id="inputRow">
            <td><textarea id="deptProcesses" class="form-control" placeholder="Detailed description"></textarea></td>
            <td><input type="text" id="timeLimit" class="form-control" placeholder="Time limit"></td>
            <td>
                <input type="text" id="offcrName" class="form-control" placeholder="Name"><br>
                <input type="text" id="offcrDesg" class="form-control" placeholder="Designation"><br>
                <input type="text" id="offcrMobile" class="form-control" placeholder="Mobile Number" maxlength="10">
            </td>
            <td></td>
        </tr>
        <!-- Add Button Row -->
        <tr id="addRowContainer">
            <td colspan="4" class="text-center">
                <a href="#" id="addRowBtn"><span class="badge bg-success">Add ( जोड़े )</span></a>
            </td>
        </tr>
    </tbody>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="align-items-center mt-4" style="text-align: center;">
                                        <button type="button" class="btn btn-light btn-label previestab"
                                            data-previous="v-pills-bill-info-tab"><i
                                                class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset (
                                            रिसेट ) </button> &nbsp;&nbsp;&nbsp;&nbsp;
                                        <button type="button"
                                            class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                            data-nexttab="v-pills-payment-tab"><i
                                                class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit (
                                            सुरक्षित करे )</button>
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
    @endsection
    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const mobileInput = document.getElementById('offcrMobile');
                if (mobileInput) {
                    mobileInput.addEventListener('input', function(e) {
                        this.value = this.value.replace(/\D/g, '');
                        if (this.value.length > 10) {
                            this.value = this.value.slice(0, 10);
                        }
                    });
                }
            });
            // Listen for clicks on elements with class 'bg-danger' (i.e., Delete badge)
            document.addEventListener('click', function(e) {
                if (e.target.closest('.bg-danger')) {
                    e.preventDefault(); // prevent any default behavior like link navigation
                    const row = e.target.closest('tr'); // find the nearest table row
                    if (row) {
                        row.remove(); // remove the row from the table
                    }
                }
            });
        </script>
        <script>
       document.getElementById('addRowBtn').addEventListener('click', function (e) {
    e.preventDefault();

    const deptProcesses = document.getElementById('deptProcesses').value.trim();
    const timeLimit = document.getElementById('timeLimit').value.trim();
    const offcrName = document.getElementById('offcrName').value.trim();
    const offcrDesg = document.getElementById('offcrDesg').value.trim();
    const offcrMobile = document.getElementById('offcrMobile').value.trim();

    if (!deptProcesses || !timeLimit || !offcrName || !offcrDesg || !offcrMobile) {
        alert("Please fill all fields.");
        return;
    }

    const row = document.createElement('tr');
    row.innerHTML = `
        <td><textarea class="form-control" name="deptProcesses[]">${deptProcesses}</textarea></td>
        <td><input type="text" class="form-control" name="timeLimit[]" value="${timeLimit}"></td>
        <td>
            <input type="text" class="form-control" name="offcrName[]" value="${offcrName}"><br>
            <input type="text" class="form-control" name="offcrDesg[]" value="${offcrDesg}"><br>
            <input type="text" class="form-control" name="offcrMobile[]" value="${offcrMobile}">
        </td>
        <td><a href="#" class="deleteRow"><span class="badge bg-danger">Delete</span></a></td>
    `;

    // Append the row to dynamicRows tbody
    const dynamicTbody = document.getElementById('dynamicRows');
    dynamicTbody.appendChild(row);

    // Clear the inputs
    document.getElementById('deptProcesses').value = '';
    document.getElementById('timeLimit').value = '';
    document.getElementById('offcrName').value = '';
    document.getElementById('offcrDesg').value = '';
    document.getElementById('offcrMobile').value = '';
});


    // Delete row logic
    document.addEventListener('click', function (e) {
        if (e.target.closest('.deleteRow')) {
            e.preventDefault();
            const row = e.target.closest('tr');
            row.remove();
        }
    });


            // Delete row functionality (still applies)
            //   document.addEventListener('click', function(e) {
            //     if (e.target.closest('.bg-danger')) {
            //       e.preventDefault();
            //       const row = e.target.closest('tr');
            //       if (row) {
            //         row.remove();
            //       }
            //     }
            //   });

            // submission process
        $('.nexttab').on('click', function() {
    let deptProcesses = [];
    let timeLimit = [];
    let offcrName = [];
    let offcrDesg = [];
    let offcrMobile = [];

    $('#dynamicRows tr').each(function() {
        let process = $(this).find('textarea[name="deptProcesses[]"]').val()?.trim();
        let time = $(this).find('input[name="timeLimit[]"]').val()?.trim();
        let name = $(this).find('input[name="offcrName[]"]').val()?.trim();
        let desg = $(this).find('input[name="offcrDesg[]"]').val()?.trim();
        let mobile = $(this).find('input[name="offcrMobile[]"]').val()?.trim();

        // Skip completely blank rows
        if (!process && !time && !name && !desg && !mobile) return;

        deptProcesses.push(process);
        timeLimit.push(time);
        offcrName.push(name);
        offcrDesg.push(desg);
        offcrMobile.push(mobile);
    });

    if (deptProcesses.length === 0) {
        alert('Please add at least one departmental process.');
        return;
    }

    const id = $('#entry_id').val();

    let payload = {
        department_id: $('#department_id').val(),
        primInitiative: $('#primInitiative').val(),
        objective: $('#objective').val(),
        offcrRemark: $('#offcrRemark').val(),
        deptProcesses,
        timeLimit,
        offcrName,
        offcrDesg,
        offcrMobile
    };

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        url: `/hundreddays/prapatra-b-entry-edit/${id}`,
        method: "POST",
        data: payload,
        success: function(res) {
            if (res.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.message,
                }).then(() => {
                    location.href = "/hundreddays/prapatra-b-entry-list";
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: res.message,
                });
            }
        },
        error: function(xhr) {
            console.error(xhr);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Something went wrong.',
            });
        }
    });
});

        </script>
    @endsection
