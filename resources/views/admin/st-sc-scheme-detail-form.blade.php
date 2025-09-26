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
                            <h4 class="mb-sm-0">अनुसूचित जाति / अनुसूचित जनजाति हेतु संचालित योजनाओं की जानकारी </h4>
                        </div>
                    </div>
                </div>
                <style>

                </style>

                <div class="row">
                    <form method="POST" action=" {{ route('serv.saveStSCSchemeDetails') }}">
                        @csrf
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">विभाग का नाम</h4>
                                </div>
                                <!-- end card header -->
                                <div class="card-body">
                                    <div class="row gy-4">

                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="valueInput" class="form-label">विभाग चुनें <span
                                                        class="redastrick">*</span></label>
                                                <select class="form-select mb-3" aria-label="Default select example"
                                                    id="st_sc_department_id" name="st_sc_department_id" required>
                                                    <option selected="" disabled>विभाग चुनें</option>
                                                    @if (!empty($masterDepartment) && isset($masterDepartment))
                                                        @foreach ($masterDepartment as $row)
                                                            <option value="{{ $row->department_id }}">
                                                                {{ $row->department_name_en }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('st_sc_department_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="valueInput" class="form-label">वित्तीय वर्ष चुनें <span
                                                        class="redastrick">*</span></label>
                                                <select class="form-select mb-3" id="fin_yr" name="fin_yr" required>
                                                    <option selected disabled>वित्तीय वर्ष चुनें</option>
                                                    <option value="2024-25">2024-25</option>
                                                    <option value="2025-26">2025-26</option>
                                                </select>
                                                @error('fin_yr')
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
                                    <h4 class="card-title mb-0 flex-grow-1">योजना की जानकारी</h4>
                                </div>
                                <!-- end card header -->
                                <div class="card-body">
                                    <div class="row gy-4">
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="scheme_name_hi" class="form-label">योजना का नाम <small>(हिंदी
                                                        में)</small><span class="redastrick">*</span></label>
                                                <input type="text" class="form-control" id="scheme_name_hi"
                                                    name="scheme_name_hi"
                                                    value="{{ old('scheme_name_hi', $popularService->scheme_name_hi ?? '') }}"
                                                    required>
                                                @error('scheme_name_hi')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="scheme_name_en" class="form-label">योजना का नाम <small>(in
                                                        English)</small><span class="redastrick">*</span></label>
                                                {{-- <input type="text" class="form-control" id="scheme_name_en" placeholder="Scheme Name" name="scheme_name_en" required> --}}
                                                <input type="text" class="form-control" id="scheme_name_en"
                                                    name="scheme_name_en"
                                                    value="{{ old('scheme_name_en', $popularService->scheme_name_en ?? '') }}"
                                                    required>
                                                @error('scheme_name_en')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="scheme_details" class="form-label">योजना का संक्षिप्त विवरण
                                                    <span class="redastrick">*</span></label>
                                                <textarea class="form-control" rows="3" cols="3" name="scheme_details" required></textarea>
                                                @error('scheme_details')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="eligible_condition" class="form-label">पात्रता की शर्ते <span
                                                        class="redastrick">*</span></label>
                                                <textarea class="form-control" rows="3" cols="3" name="eligible_condition" required></textarea>
                                                @error('eligible_condition')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <!-- Labels -->
                                                <label for="financial_target" class="form-label"
                                                    id="label_financial_target">
                                                    चुने गये वर्ष हेतु वित्तीय लक्ष्य <span class="redastrick">*</span>
                                                </label>
                                                {{-- <input type="date" class="form-control" id="financial_target" name="financial_target" placeholder="mention the date"> --}}
                                                <input type="text" class="form-control" name="financial_target" required>
                                                @error('financial_target')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="numeric_target" class="form-label" id="label_numeric_target">
                                                    चुने गये वर्ष हेतु संख्यातम्क लक्ष्य <span class="redastrick">*</span>
                                                </label>
                                                {{-- <input type="date" class="form-control" id="numeric_target" name="numeric_target" placeholder="mention the date"> --}}
                                                <input type="text" class="form-control" name="numeric_target" required>
                                                @error('numeric_target')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="physical_achievement" class="form-label"
                                                    id="label_physical_achievement">
                                                    चुने गये वर्ष की भौतिक उपलब्धि <span class="redastrick">*</span>
                                                </label>
                                                {{-- <input type="date" class="form-control" id="physical_achievement" name="physical_achievement" placeholder="mention the date"> --}}
                                                <input type="text" class="form-control" name="physical_achievement"
                                                    required>
                                                @error('physical_achievement')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="financial_achievement" class="form-label"
                                                    id="label_financial_achievement">
                                                    चुने गये वर्ष की वित्तीय उपलब्धि <span class="redastrick">*</span>
                                                </label>
                                                {{-- <input type="date" class="form-control" id="financial_achievement" name="financial_achievement" placeholder="mention the date"> --}}
                                                <input type="text" class="form-control" name="financial_achievement"
                                                    required>
                                                @error('financial_achievement')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 col-md-6">
                                            <div>
                                                <label for="remarks" class="form-label">रिमार्क </label>
                                                <textarea class="form-control" aria-label="With textarea" id="remarks" name="remarks" placeholder="Remarks"
                                                    rows="3">{{ old('remarks', $popularService->remark ?? '') }}</textarea>
                                                @error('remarks')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                     @if(session('user_level_id') == '6')
                                    <div class="align-items-center mt-4" style="text-align: center;">
                                        <button type="reset" class="btn btn-light btn-label previestab"
                                            data-previous="v-pills-bill-info-tab"><i
                                                class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset
                                        </button> &nbsp;&nbsp;&nbsp;&nbsp;
                                        <button type="submit"
                                            class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                            data-nexttab="v-pills-payment-tab"><i
                                                class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>
                                            {{ isset($popularService) ? 'Update' : 'Submit' }}</button>
                                    </div>
                                    <!--end row-->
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
    @if (session('status') === 'success')
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('statusMsg') }}',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        </script>
    @elseif (session('status') === 'danger')
        <script>
            Swal.fire({
                icon: 'danger',
                title: 'Error!',
                text: '{{ session('statusMsg') }}',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            }); </script>
    @endif
                <script>
                $(document).ready(function() {
                    // Store original HTML instead of text
                    var originalLabels = {
                        financial_target: $("#label_financial_target").html(),
                        numeric_target: $("#label_numeric_target").html(),
                        physical_achievement: $("#label_physical_achievement").html(),
                        financial_achievement: $("#label_financial_achievement").html()
                    };

                    $("#fin_yr").on("change", function() {
                        var selectedYear = $(this).find("option:selected").text();

                        if (selectedYear !== "वित्तीय वर्ष चुनें") {
                            $("#label_financial_target").html(originalLabels.financial_target + " (" +
                                selectedYear + ")");
                            $("#label_numeric_target").html(originalLabels.numeric_target + " (" + selectedYear +
                                ")");
                            $("#label_physical_achievement").html(originalLabels.physical_achievement + " (" +
                                selectedYear + ")");
                            $("#label_financial_achievement").html(originalLabels.financial_achievement + " (" +
                                selectedYear + ")");
                        }
                    });
                });
        </script>
    @endsection
