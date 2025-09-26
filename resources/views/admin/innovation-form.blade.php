@extends('admin.layouts.adminLayout')
{{-- @section('title', 'Dashboard') --}}
<link href="{{ asset('admin-assets/css/gg-asset.css') }}" rel="stylesheet" type="text/css" />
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
                            <h4 class="mb-sm-0">Innovation Form</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">General Instructions</h4>
                                {{-- <div class="alert alert-warning alert-dismissible alert-label-icon rounded-label fade show" role="alert">
                                 <i class="ri-alert-line label-icon"></i><strong>Note: </strong> - New innovation entry has not yet started. It will begin once official instructions are issued.
                                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div> --}}
                            </div>
                            <!-- end card header -->
                            <div class="card-body">
                                <div class="live-preview">
                                    <p>
                                        1. Application form should be filled by Heads of Departments/ District Collectors/
                                        District Magistrates.<br>
                                        2. For sharing additional information, option to upload supporting documents,
                                        photographs and videos has been given.<br>
                                        3. All the values entered by Head of Department/District Collector/ District
                                        Magistrate in the application form would be validated by the concerned
                                        Department.<br>
                                        4. Department of Good Governance & Convergence may seek more information (supporting
                                        documents) if required
                                    </p>

                                    <!--end row-->
                                </div>

                            </div>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->


                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Innovation Form</h4>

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
                                {{-- @if (session('status'))
                                    <div class="alert alert-{{session('status')}} alert-dismissible fade show" role="alert">
                                       {{ session('statusMsg') }}
                                    </div>
                                 @endif --}}
                                <form action="{{ route('admin.saveInnovation') }}" method="post"
                                    enctype="multipart/form-data">
                                    <div class="row gy-4">
                                        @csrf
                                        @if(@session('user_level_id')!=4)
                                        <div class="col-xxl-4 col-md-6">
                                            <label for="innovation_district_id" class="form-label">District <span
                                                    class="redastrick">*</span><br><code><br></code></label>
                                            <select id="innovation_district_id" name="innovation_district_id"
                                                class="form-select mb-3" aria-label="Default select example">
                                                <option value="" selected>Select District</option>
                                                @if (!empty($masterDistrict) && isset($masterDistrict))
                                                    @foreach ($masterDistrict as $row)
                                                        <option value="{{ $row->district_lgd_code }}">
                                                            {{ $row->district_name_en }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('innovation_district_id')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        @elseif (@session('user_level_id')==4)
                                            <div class="col-xxl-4 col-md-6">
                                                <label for="innovation_circle_id" class="form-label">Circle <span
                                                        class="redastrick">*</span><br><code><br></code></label>
                                                <select id="innovation_circle_id" name="innovation_circle_id"
                                                    class="form-select mb-3" aria-label="Default select example">
                                                    <option value="" selected>Select Circle</option>
                                                    @if (!empty($masterCircle) && isset($masterCircle))
                                                        @foreach ($masterCircle as $circle)
                                                            <option value="{{ $circle->circle_id }}">
                                                                {{ $circle->circle_name_en }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('innovation_circle_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endif
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="innovation_title_en" class="form-label">Innovation Title <span
                                                        class="redastrick">*</span><br><code>(Character cap:
                                                        500.)</code></label>
                                                <input type="text" class="form-control" id="innovation_title_en"
                                                    name="innovation_title_en" placeholder="Innovation Title" required>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="innvoation_title_hi" class="form-label">Innovation Title (in
                                                    Hindi)<span class="redastrick">*</span><br><code>(Character cap:
                                                        500.)</code></label>
                                                <input type="text" class="form-control" id="innvoation_title_hi"
                                                    name="innvoation_title_hi" placeholder="Innovation Title in Hindi"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="innovation_start_date" class="form-label">Innovation Start
                                                    Date<span class="redastrick">*</span><br><code><br></code></label>
                                                <input type="date" class="form-control" id="innovation_start_date"
                                                    name="innovation_start_date" required>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="innovation_end_date" class="form-label">Innovation End
                                                    Date<br><code><br></code></label>
                                                <input type="date" class="form-control" id="innovation_end_date"
                                                    name="innovation_end_date">
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="innovation_status" class="form-label">Innovation Status<span
                                                        class="redastrick">*</span><br><code><br></code></label>
                                                <select class="form-select mb-3" aria-label="Default select example"
                                                    id="innovation_status" name="innovation_status" required>
                                                    <option value="" selected>Select Status</option>
                                                    <option value="O">Ongoing</option>
                                                    <option value="C">Complete</option>
                                                    <option value="I">Incomplete</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="nodal_officer_name" class="form-label">Nodal Officer for
                                                    Innovation <span
                                                        class="redastrick">*</span><br><code><br></code></label>
                                                <input type="text" class="form-control" id="nodal_officer_name"
                                                    name="nodal_officer_name" placeholder="Nodal Officer Name" required>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="nodal_officer_designation" class="form-label">Nodal Officer
                                                    Designation <span
                                                        class="redastrick">*</span><br><code><br></code></label>
                                                <input type="text" class="form-control" id="nodal_officer_designation"
                                                    name="nodal_officer_designation"
                                                    placeholder="Nodal Officer Designation" required>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="nodal_officer_contact" class="form-label">Nodal Officer
                                                    Contact <span class="redastrick">*</span><br><code><br></code></label>
                                                <input type="number" class="form-control" id="nodal_officer_contact"
                                                    name="nodal_officer_contact" maxlength="10"
                                                    placeholder="Nodal Officer Contact" required>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="innovation_department_id" class="form-label">Nodal Dept of
                                                    Innovation <span class="redastrick">*</span><br><code>(Character cap:
                                                        500.)</code></label>
                                                <select class="form-select mb-3" aria-label="Default select example"
                                                    id="innovation_department_id" name="innovation_department_id">
                                                    <option value="" selected>Select Department </option>
                                                    @if (!empty($masterDepartment) && isset($masterDepartment))
                                                        @foreach ($masterDepartment as $row)
                                                            <option value="{{ $row->department_id }}">
                                                                {{ $row->department_name_en }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('innovation_department_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="category_id" class="form-label">Category <span
                                                        class="redastrick">*</span><br><code><br></code></label>
                                                <select class="form-select mb-3" aria-label="Default select example"
                                                    id="category_id" name="category_id">
                                                    <option value="" selected>Select your Status </option>
                                                    @if (!empty($masterCategory) && isset($masterCategory))
                                                        @foreach ($masterCategory as $row)
                                                            <option value="{{ $row->category_id }}">
                                                                {{ $row->category_name_en }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('category_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="problem_addressed" class="form-label">Problem Addressed <span
                                                        class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Problem Addressed " rows="3"
                                                    name="problem_addressed" id="problem_addressed" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="existing_situation" class="form-label">Existing situation
                                                    before the innovation <span
                                                        class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Existing situation before the innovation"
                                                    name="existing_situation" id="existing_situation" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="innovation_details" class="form-label">Innovation Detail <span
                                                        class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Innovation Detail" name="innovation_details"
                                                    id="innovation_details" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div>
                                                <label for="nodalDEpt" class="form-label">Business Process Re-engineering
                                                    or Legal Changes involved <span class="redastrick">*</span></label>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="legal_changes"
                                                        id="flexRadioDefault1" value="Y" onclick="toggleDiv(true)">
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        Yes
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="legal_changes"
                                                        id="flexRadioDefault2" value="N" checked=""
                                                        onclick="toggleDiv(false)">
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6" id="infoDiv">
                                            <div>
                                                <label for="legal_changes_details" class="form-label">Details (if Yes)
                                                    <span class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Details (if Yes)"
                                                    name="legal_changes_details" id="legal_changes_details" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="outcomes" class="form-label">Outcomes <span
                                                        class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Outcomes" name="outcomes" id="outcomes"
                                                    rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="citizen_centricity" class="form-label">Citizen Centricity
                                                    <span class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Citizen Centricity" name="citizen_centricity"
                                                    id="citizen_centricity" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="financial_outlay" class="form-label">
                                                    Financial outlay (INR in Lakhs)
                                                    <span class="redastrick">*</span><br>
                                                    <code>Max: 99999999.99</code>
                                                </label>
                                                <input type="text" class="form-control" id="financial_outlay"
                                                    name="financial_outlay" placeholder="Financial outlay (INR in Lakhs)" step="0.01" min="0"
                                                    required>
                                            </div>
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="cost_saving" class="form-label">Cost Saving from the project
                                                    (INR in Lakhs) <span class="redastrick">*</span><br><code>Ex :
                                                        1500000</code></label>
                                                <input type="number" class="form-control" id="cost_saving" step="0.01" min="0"
                                                    name="cost_saving" placeholder="(INR in Lakhs)" required>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="lesson_learnt" class="form-label">Lesson Learnt <span
                                                        class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Lesson Learnt" name="lesson_learnt"
                                                    id="lesson_learnt" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div>
                                                <p class="fw-medium">Replicable <span class="redastrick">*</span></p>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="is_replicable"
                                                        value="Y" id="flexRadioDefault3" onclick="toggleDiv1(true)">
                                                    <label class="form-check-label" for="flexRadioDefault3">
                                                        Yes
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="is_replicable"
                                                        value="N" id="flexRadioDefault4" checked=""
                                                        onclick="toggleDiv1(false)">
                                                    <label class="form-check-label" for="flexRadioDefault4">
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6" id="infoDiv1">
                                            <div>
                                                <label for="replicable_details" class="form-label">Replicable Details (if
                                                    Yes) <span class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Details (if Yes)" name="replicable_details"
                                                    id="replicable_details" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="replication_strategy" class="form-label">Replication Strategy
                                                    for state <span class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Replication Strategy for state"
                                                    name="replication_strategy" id="replication_strategy" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div>
                                                <p class="fw-medium">Any other information relevant to the innovation <span
                                                        class="redastrick">*</span></p>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio"
                                                        name="other_information" value="Y" id="flexRadioDefault5"
                                                        onclick="toggleDiv2(true)">
                                                    <label class="form-check-label" for="flexRadioDefault5">
                                                        Yes
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                        name="other_information" value="N" id="flexRadioDefault6"
                                                        checked="" onclick="toggleDiv2(false)">
                                                    <label class="form-check-label" for="flexRadioDefault6">
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6" id="infoDiv2">
                                            <div>
                                                <label for="other_info_details" class="form-label">Other Information (if
                                                    Yes) <span class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Other Information (if Yes)"
                                                    name="other_info_details" id="other_info_details" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="key_achievements" class="form-label">Key achievements/impact
                                                    <span class="redastrick">*</span><br><code>(Character cap:
                                                        5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Key achievements/impact"
                                                    name="key_achievements" id="key_achievements" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        {{-- <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="case_study" class="form-label">Individual case study(if
                                                    any)<br><code>(Character cap: 5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="(if any)" name="case_study" id="case_study"
                                                    rows="3"></textarea>
                                                <button class="btn btn-sm btn-success edit-item-btn d-none"
                                                    data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"
                                                    style="margin-top: 10px;">View Order No. ई 1-01/2025/एक-2 डीटी dt.
                                                    19.04.2025</button>

                                            </div>
                                        </div> --}}
                                        <div class="col-lg-4 col-md-6 d-none">
                                            <div>
                                                <p class="fw-medium">As per State vide order No ई 1-01/2025/एक-2 डीटी dt.
                                                    19.04.2025, Charge Note Handed Over ? <span class="redastrick">*</span>
                                                </p>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="charge_note"
                                                        value="Y" id="flexRadioDefault7"
                                                        onclick="toggleDiv3(false)">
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
                                        <div class="col-xxl-4 col-md-6" id="infoDiv3">
                                            <div>
                                                <label for="remark" class="form-label">Remarks (if
                                                    No)<br><code>(Character cap: 5000.)</code></label>
                                                <textarea class="form-control" aria-label="With textarea" placeholder="Remarks (if No)" name="remark"
                                                    id="remark" rows="3"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="nodalDEpt" class="form-label">Video URL<br>
                                                    <code>(Max: 2,048 KB)</code></label>
                                                <input type="url" class="form-control"
                                                    placeholder="Enter Video URL (If Any)" id="video_url"
                                                    name="video_url">
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="nodalDEpt" class="form-label">Presentation<br><code>(.pdf,
                                                        .png, .doc, .jpg)
                                                        Max: 2,048 KB</code></label>
                                                <input type="file" class="form-control" id="presentation"
                                                    name="presentation" accept=".pdf,.png,.doc,.jpg">
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                            <div>
                                                <label for="nodalDEpt" class="form-label">Other Documents<br><code>(.pdf,
                                                        .png, .doc, .jpg)
                                                        Max: 2,048 KB</code></label>
                                                <input type="file" class="form-control" id="other_docs"
                                                    name="other_docs" accept=".pdf,.png,.doc,.jpg">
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
                            <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog"
                                aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="myLargeModalLabel">Order No. ई 1-01/2025/एक-2 डीटी
                                                dt. 19.04.2025</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body" style="min-height: 450px;">
                                            <embed src="{{ asset('admin-assets/docs/transfer.pdf') }}" height="700"
                                                width="750">
                                            <!-- <a class="iframeLink" href="{{ asset('admin-assets/docs/transfer.pdf') }}"> User guide </a> -->
                                            <!-- <iframe src="{{ asset('admin-assets/docs/transfer.pdf') }}" width="800" height="600"> -->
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
                    </div>
                </div>
                <!--end col-->
            </div>

        </div>
    </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById("financial_outlay").addEventListener("input", function(e) {
            let value = e.target.value;

            // Remove non-numeric and more than one dot
            value = value.replace(/[^0-9.]/g, ''); // Remove all except digits and dot
            const parts = value.split('.');

            // Limit to only one decimal point
            if (parts.length > 2) {
                value = parts[0] + '.' + parts[1]; // ignore additional parts
            }

            // Limit decimal digits to 2
            if (parts.length === 2) {
                parts[1] = parts[1].substring(0, 2); // max 2 digits after decimal
                value = parts[0] + '.' + parts[1];
            }

            // Limit max value to 99999999.99
            if (parseFloat(value) > 99999999.99) {
                value = '99999999.99';
            }

            e.target.value = value;
        });

        function toggleDiv(show) {
            document.getElementById('infoDiv').style.display = show ? 'block' : 'none';
        }

        function toggleDiv1(show) {
            document.getElementById('infoDiv1').style.display = show ? 'block' : 'none';
        }

        function toggleDiv2(show) {
            document.getElementById('infoDiv2').style.display = show ? 'block' : 'none';
        }

        function toggleDiv3(show) {
            document.getElementById('infoDiv3').style.display = show ? 'block' : 'none';
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#presentation').on('change', function() {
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
            $('#other_docs').on('change', function() {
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
            });
        </script>
    @endif
@endsection
