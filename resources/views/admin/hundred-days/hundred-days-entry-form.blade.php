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
               <h4 class="mb-sm-0">प्रपत्र - "ब"</h4>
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
                  <h4 class="card-title mb-0 flex-grow-1">प्रपत्र - "ब"</h4>
               </div>
               <!-- end card header -->
               <div class="card-body">
                  <div class="row gy-4">
                     <div class="col-xxl-6 col-md-4">
                        <div>
                           <label for="primInitiative" class="form-label">Primary Initiative ( प्राथमिक पहल ) <span class="redastrick">*</span></label>
                           <textarea class="form-control" aria-label="With textarea" id="primInitiative" name="primInitiative" placeholder="Primary Initiative" rows="3" required></textarea>
                        </div>
                     </div>
                     <div class="col-xxl-6 col-md-4">
                        <div>
                           <label for="primInitiative" class="form-label">Objective ( उद्देश्य ) <span class="redastrick">*</span></label>
                           <textarea class="form-control" aria-label="With textarea" id="primInitiative" name="primInitiative" placeholder="Objective" rows="3" required></textarea>
                        </div>
                     </div>
                     <div class="col-xxl-6 col-md-4">
                        <div>
                           <label for="offcrRemark" class="form-label">Remark ( रिमार्क ) <span class="redastrick">*</span></label>
                           <textarea class="form-control" aria-label="With textarea" id="offcrRemark" name="offcrRemark" placeholder="Detailed description" rows="3" width="100" required></textarea>
                        </div>
                     </div>
                     <div class="live-preview">
                        <div class="table-responsive">
                           <table class="table table-bordered border-secondary table-nowrap align-middle mb-0">
                              <thead>
                                 <tr>
                                    <th scope="col">Detailed description of the departmental <br> processes to be followed for the initiative (in sequence)
                                        <br> ( पहल हेतु अपनाई जाने वाली विभागीय <br> प्रक्रियाओ का विस्तृत विवरण [क्रमबद्ध] )
                                    </th>
                                    <th scope="col">Time limit for <br>each process <br> ( प्रत्येक प्रक्रिया हेतु समय-सीमा )</th>
                                    <th scope="col">Details of the officer responsible<br> for each process <br>( प्रत्येक प्रक्रिया हेतु जवाबदार अधिकारी का विवरण )</th>
                                    <th scope="col">Add / Remove <br>( जोड़े / हटाये )</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td><textarea class="form-control" aria-label="With textarea" id="deptProcesses" name="deptProcesses" placeholder="Detailed description" rows="3" required></textarea></td>
                                    <td><input type="text" class="form-control" id="timeLimit" name="timeLimit" placeholder="Time limit for each process" required></td>
                                    <td><input type="text" class="form-control" id="offcrName" name="offcrName" placeholder="Name" required><br>
                                       <input type="text" class="form-control" id="offcrDesg" name="offcrDesg" placeholder="Designation" required><br>
                                       <input type="text" class="form-control" id="offcrMobile" name="offcrMobile" placeholder="Mobile Number" required maxlength="10">
                                    </td>
                                    <td>
                                       <a href="#" id="addRowBtn"><span class="badge bg-success">Add ( जोड़े )</span></a>
                                    </td>
                                 </tr>

                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
                  <div class="align-items-center mt-4" style="text-align: center;">
                     <button type="button" class="btn btn-light btn-label previestab" data-previous="v-pills-bill-info-tab"><i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset ( रिसेट ) </button> &nbsp;&nbsp;&nbsp;&nbsp;
                     <button type="button" class="btn btn-success btn-label right ms-auto nexttab nexttab" data-nexttab="v-pills-payment-tab"><i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit ( सुरक्षित करे )</button>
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
    document.getElementById('offcrMobile').addEventListener('input', function (e) {
    // Remove non-numeric characters
    this.value = this.value.replace(/\D/g, '');

    // Limit to 10 digits
    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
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
  document.getElementById('addRowBtn').addEventListener('click', function(e) {
    e.preventDefault();

    // Get input values
    const deptProcesses = document.getElementById('deptProcesses').value.trim();
    const timeLimit = document.getElementById('timeLimit').value.trim();
    const offcrName = document.getElementById('offcrName').value.trim();
    const offcrDesg = document.getElementById('offcrDesg').value.trim();
    const offcrMobile = document.getElementById('offcrMobile').value.trim();

    // Basic validation
    if (!deptProcesses || !timeLimit || !offcrName || !offcrDesg || !offcrMobile) {
      alert("Please fill in all fields before adding.");
      return;
    }

    // Create new table row
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
      <td>${deptProcesses}</td>
      <td>${timeLimit}</td>
      <td>
        <span>${offcrName}</span><br>
        <span>${offcrDesg}</span><br>
        <span>${offcrMobile}</span>
      </td>
      <td>
        <a href="#"><span class="badge bg-danger">Delete</span></a>
      </td>
    `;

    // Append row to table body
    const tbody = document.querySelector('table tbody');
    tbody.appendChild(newRow);

    // Clear form fields after adding
    document.getElementById('deptProcesses').value = '';
    document.getElementById('timeLimit').value = '';
    document.getElementById('offcrName').value = '';
    document.getElementById('offcrDesg').value = '';
    document.getElementById('offcrMobile').value = '';
  });

  // Delete row functionality (still applies)
  document.addEventListener('click', function(e) {
    if (e.target.closest('.bg-danger')) {
      e.preventDefault();
      const row = e.target.closest('tr');
      if (row) {
        row.remove();
      }
    }
  });

  // submission process
    $('.nexttab').on('click', function () {
    let activities = [];

    $('table tbody tr').each(function () {
        // Skip the row that contains input fields (the one used to add new entries)
        if ($(this).find('textarea, input').length > 0) return;

        activities.push({
            deptProcesses: $(this).find('td:eq(0)').text().trim(),
            timeLimit: $(this).find('td:eq(1)').text().trim(),
            offcrName: $(this).find('td:eq(2)').find('span').eq(0).text().trim(),
            offcrDesg: $(this).find('td:eq(2)').find('span').eq(1).text().trim(),
            offcrMobile: $(this).find('td:eq(2)').find('span').eq(2).text().trim(),
        });
    });
    // ✅ Check if at least one row was added
    if (activities.length === 0) {
        alert('Please add at least one departmental process using the "Add" button.');
        return;
    }

    let payload = {
        department_id: $('#department_id').val(),
        primInitiative: $('#primInitiative').val(),
        objective: $('#primInitiative').val(), // <-- Consider changing this to actual Objective field ID
        offcrRemark: $('#offcrRemark').val(),
        activities: activities
    };

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

 $.ajax({
    url: "{{ route('hundred.HundredDaysEntryForm') }}",
    method: "POST",
    data: payload,
    success: function (res) {
        if (res.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: res.message,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            }).then(() => {
                location.reload(); // or redirect to another page
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: res.message,
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        }
    },
    error: function (xhr) {
        console.error(xhr);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: xhr.responseJSON?.message || 'Something went wrong.',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    }
});

});

</script>

@endsection
