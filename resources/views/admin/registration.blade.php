<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
   <head>
      <meta charset="utf-8" />
      <title>Innovation Forms | Chhattisgarh Good Governance and Convergence (GGC)</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
      <meta content="Themesbrand" name="author" />
      <!-- App favicon -->
      <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico')}}">
      <!-- Layout config Js -->
      <script src="{{ asset('admin-assets/js/layout.js')}}"></script>
      <!-- Bootstrap Css -->
      <link href="{{ asset('admin-assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
      <!-- Icons Css -->
      <link href="{{ asset('admin-assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
      <!-- App Css-->
      <link href="{{ asset('admin-assets/css/app.min.css')}}" rel="stylesheet" type="text/css" />
      <!-- custom Css-->
      <link href="{{ asset('admin-assets/css/custom.min.css')}}" rel="stylesheet" type="text/css" />
      <link href="{{ asset('admin-assets/css/gg-asset.css')}}" rel="stylesheet" type="text/css" />
   </head>
   <body>
      <!-- Begin page -->
      <div id="layout-wrapper">
         <header id="page-topbar">
            <div class="layout-width">
               <div class="navbar-header">
                  <div class="d-flex">
                     <!-- LOGO -->
                     <div class="navbar-brand-box horizontal-logo">
                        <a href="./dashboard" class="logo logo-dark">
                        <span class="logo-sm">
                        <img src="{{ asset('admin-assets/images/logo-sm.png')}}" alt="" height="22"height="22">
                        </span>
                        <span class="logo-lg">
                        <img src="{{ asset('admin-assets/images/logo-dark.png')}}" alt="" height="100">
                        </span>
                        </a>
                        <a href="./dashboard" class="logo logo-light">
                        <span class="logo-sm">
                        <img src="{{ asset('admin-assets/images/logo-sm.png')}}" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                        <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
                        </span>
                        </a>
                     </div>
                     <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                     <span class="hamburger-icon">
                     <span></span>
                     <span></span>
                     <span></span>
                     </span>
                     </button>
                     <h2 class="h2_head">Chhattisgarh Good Governance and Convergence (GGC)</h2>
                  </div>
                  <div class="d-flex align-items-center">
                     <div class="dropdown d-md-none topbar-head-dropdown header-item">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-search fs-22"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-search-dropdown">
                           <form class="p-3">
                              <div class="form-group m-0">
                                 <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                                    <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>


                     <div class="dropdown ms-sm-3 header-item topbar-user">
                        <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                        <img class="rounded-circle header-profile-user" src="{{ asset('admin-assets/images/users/avatar-1.jpg')}}" alt="Header Avatar">
                        <span class="text-start ms-xl-2">
                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">CIP0001</span>
                        <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Admin</span>
                        </span>
                        </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="change-password"><i class="mdi mdi-onepassword text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Change Password</span></a>
                        <a class="dropdown-item" href="logout"><i class="mdi mdi-logout fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </header>
         <!-- removeNotificationModal -->
         <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
               <div class="modal-content">
                  <div class="modal-header">
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="NotificationModalbtn-close"></button>
                  </div>
                  <div class="modal-body">
                     <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                           <h4>Are you sure ?</h4>
                           <p class="mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                        </div>
                     </div>
                     <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete It!</button>
                     </div>
                  </div>
               </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
         </div>
         <!-- /.modal -->
         <!-- ========== App Menu ========== -->
         <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
               <!-- Dark Logo-->
               <a href="./dashboard" class="logo logo-dark">
               <span class="logo-sm">
               <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="50">
               </span>
               <span class="logo-lg">
               <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
               </span>
               </a>
               <!-- Light Logo-->
               <a href="./dashboard" class="logo logo-light">
               <span class="logo-sm">
               <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="50">
               </span>
               <span class="logo-lg">
               <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
               </span>
               </a>
               <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
               <i class="ri-record-circle-line"></i>
               </button>
            </div>
            <div id="scrollbar">
               <div class="container-fluid">
                  <div id="two-column-menu">
                  </div>
                  <ul class="navbar-nav" id="navbar-nav">
                     <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                     <!-- <li class="nav-item">
                           <a class="nav-link menu-link" href="dashboard">
                              <i class="ri-file-list-3-line"></i> <span data-key="t-widgets">Dashboard</span>
                           </a>
                     </li> -->
                     <li class="nav-item">
                        <a class="nav-link menu-link" href="innovation-form">
                        <i class="ri-file-list-3-line"></i> <span data-key="t-widgets">Innovation Form </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link menu-link" href="innovation-report">
                        <i class="ri-layout-grid-line"></i> <span data-key="t-widgets">Innovation Reports</span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link menu-link" href="change-notes-status">
                        <i class="ri-layout-grid-line"></i> <span data-key="t-widgets">Transfer Form</span>
                        </a>
                     </li>
                  </ul>
               </div>
               <!-- Sidebar -->
            </div>
            <div class="sidebar-background"></div>
         </div>
         <!-- Left Sidebar End -->
         <!-- Vertical Overlay-->
         <div class="vertical-overlay"></div>
         <!-- ============================================================== -->
         <!-- Start right Content here -->
         <!-- ============================================================== -->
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

                           </div>
                           <!-- end card header -->
                           <div class="card-body">
                              <div class="live-preview">
                              <p>
                                 1. Application form should be filled by Heads of Departments/ District Collectors/ District Magistrates.<br>
                                 2. For sharing additional information, option to upload supporting documents, photographs and videos has been given.<br>
                                 3. All the values entered by Head of Department/District Collector/ District Magistrate in the application form would be validated by the concerned Department.<br>
                                 4. Department of Good Governance & Convergence may seek more information (supporting documents) if required
                              </p>

                                 <!--end row-->
                              </div>

                           </div>
                        </div>
                     </div>
                     <!--end col-->
                  </div>
                  <!--end row-->

                  <style>
                     .redastrick{
                        color: red;
                     }
                     #infoDiv, #infoDiv1, #infoDiv2, #infoDiv3 {
                        display: none;
                     }
                  </style>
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
                                 {{-- @if(session('status'))
                                    <div class="alert alert-{{session('status')}} alert-dismissible fade show" role="alert">
                                       {{ session('statusMsg') }}
                                    </div>
                                 @endif --}}
                                <form action="{{ route('admin.saveInnovation') }}" method="post" enctype="multipart/form-data">
                                 <div class="row gy-4">
                                    @csrf
                                    <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="valueInput" class="form-label">District <span class="redastrick">*</span><br><code><br></code></label>
                                                <select id="district" name="district" class="form-select mb-3" aria-label="Default select example" required>
                                                   <option value="" selected>All Districts</option>
                                                   @if(!empty($masterDistrict) && isset($masterDistrict))
                                                      @foreach($masterDistrict as $row)
                                                         <option value="{{ $row->district_lgd_code }}">{{ $row->district_name_en }}</option>
                                                      @endforeach
                                                   @endif
                                                </select>
                                                @error('district')
                                                   <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="innvoation_title" class="form-label">Innovation Title <span class="redastrick">*</span><br><code>(Character cap: 500.)</code></label>
                                             <input type="text" class="form-control" id="innvoation_title" name="innvoation_title" placeholder="Innovation Title" required>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="innvoation_title_hi" class="form-label">Innovation Title (in Hindi)<span class="redastrick">*</span><br><code>(Character cap: 500.)</code></label>
                                             <input type="text" class="form-control" id="innvoation_title_hi" name="innvoation_title_hi" placeholder="Innovation Title in Hindi" required>
                                          </div>
                                       </div>
                                       <!--end col-->
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="nodal_officer" class="form-label">Nodal Officer for Innovation <span class="redastrick">*</span><br><code>(Character cap: 500.)</code></label>
                                             <input type="text" class="form-control" id="nodal_officer" name="nodal_officer" placeholder="Nodal Officer for Innovation" required>
                                          </div>
                                       </div>
                                       <!--end col-->
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="nodal_dept" class="form-label">Nodal Dept of Innovation <span class="redastrick">*</span><br><code>(Character cap: 500.)</code></label>
                                             <select class="form-select mb-3" aria-label="Default select example" id="nodal_dept" name="nodal_dept">
                                                <option value="" selected>Select Department </option>
                                                @if(!empty($masterDepartment) && isset($masterDepartment))
                                                   @foreach($masterDepartment as $row)
                                                      <option value="{{ $row->department_id }}">{{ $row->department_name_en }}</option>
                                                   @endforeach
                                                @endif
                                             </select>
                                             @error('nodal_dept')
                                                <div class="text-danger">{{ $message }}</div>
                                             @enderror
                                          </div>
                                       </div>
                                       <!--end col-->
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="category" class="form-label">Category <span class="redastrick">*</span><br><code><br></code></label>
                                             <select class="form-select mb-3" aria-label="Default select example" id="category" name="category">
                                                <option value="" selected>Select your Status </option>
                                                @if(!empty($masterCategory) && isset($masterCategory))
                                                   @foreach($masterCategory as $row)
                                                      <option value="{{ $row->id }}">{{ $row->category_name_en }}</option>
                                                   @endforeach
                                                @endif
                                             </select>
                                             @error('category')
                                                <div class="text-danger">{{ $message }}</div>
                                             @enderror
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="addressed_problem" class="form-label">Problem Addressed <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Problem Addressed " rows="3" name="addressed_problem" id="addressed_problem" required></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="existing_situation" class="form-label">Existing situation before the innovation  <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Existing situation before the innovation" name="existing_situation" id="existing_situation" rows="3" required></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="innovation_detail" class="form-label">Innovation Detail  <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Innovation Detail" name="innovation_detail" id="innovation_detail" rows="3" required></textarea>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div>
                                                <label for="nodalDEpt" class="form-label">Business Process Re-engineering or Legal Changes involved <span class="redastrick">*</span></label>
                                                <div class="form-check mb-2">
                                                   <input class="form-check-input" type="radio" name="legal_changes" id="flexRadioDefault1" value="Y" onclick="toggleDiv(true)">
                                                   <label class="form-check-label" for="flexRadioDefault1" >
                                                      Yes
                                                   </label>
                                                </div>
                                                <div class="form-check">
                                                   <input class="form-check-input" type="radio" name="legal_changes" id="flexRadioDefault2" value="N" checked="" onclick="toggleDiv(false)">
                                                   <label class="form-check-label" for="flexRadioDefault2">
                                                      No
                                                   </label>
                                                </div>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6" id="infoDiv">
                                          <div>
                                             <label for="legal_changes_details" class="form-label">Details (if Yes) <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Details (if Yes)" name="legal_changes_details" id="legal_changes_details" rows="3"></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="outcomes" class="form-label">Outcomes <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Outcomes" name="outcomes" id="outcomes" rows="3" required></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="citizen_centricity" class="form-label">Citizen Centricity <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Citizen Centricity" name="citizen_centricity" id="citizen_centricity" rows="3" required></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="financial_outlay" class="form-label">Financial outlay (INR in Lakhs)  <span class="redastrick">*</span><br><code>Ex : 1500000</code></label>
                                             <input type="number" class="form-control" id="financial_outlay" name="financial_outlay" placeholder="Financial outlay (INR in Lakhs)" required>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="cost_saving" class="form-label">Cost Saving from the project (INR in Lakhs) <span class="redastrick">*</span><br><code>Ex : 1500000</code></label>
                                             <input type="number" class="form-control" id="cost_saving" name="cost_saving" placeholder="(INR in Lakhs)" required>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div>
                                                <p class="fw-medium">Replicable  <span class="redastrick">*</span></p>
                                                <div class="form-check mb-2">
                                                   <input class="form-check-input" type="radio" name="replicable" value="Y" id="flexRadioDefault3" onclick="toggleDiv1(true)">
                                                   <label class="form-check-label" for="flexRadioDefault3">
                                                      Yes
                                                   </label>
                                                </div>
                                                <div class="form-check">
                                                   <input class="form-check-input" type="radio" name="replicable" value="N" id="flexRadioDefault4" checked="" onclick="toggleDiv1(false)">
                                                   <label class="form-check-label" for="flexRadioDefault4">
                                                      No
                                                   </label>
                                                </div>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6" id="infoDiv1">
                                          <div>
                                             <label for="replicable_details" class="form-label">Replicable Details (if Yes) <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Details (if Yes)" name="replicable_details" id="replicable_details" rows="3"></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="lesson_learnt" class="form-label">Lesson Learnt <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Lesson Learnt" name="lesson_learnt" id="lesson_learnt" rows="3" required></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="replication_strategy" class="form-label">Replication Strategy for state <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Replication Strategy for state" name="replication_strategy" id="replication_strategy" rows="3" required></textarea>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div>
                                                <p class="fw-medium">Any other information relevant to the innovation  <span class="redastrick">*</span></p>
                                                <div class="form-check mb-2">
                                                   <input class="form-check-input" type="radio" name="other_information" value="Y" id="flexRadioDefault5" onclick="toggleDiv2(true)">
                                                   <label class="form-check-label" for="flexRadioDefault5">
                                                      Yes
                                                   </label>
                                                </div>
                                                <div class="form-check">
                                                   <input class="form-check-input" type="radio" name="other_information" value="N" id="flexRadioDefault6" checked="" onclick="toggleDiv2(false)">
                                                   <label class="form-check-label" for="flexRadioDefault6">
                                                      No
                                                   </label>
                                                </div>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6" id="infoDiv2">
                                          <div>
                                             <label for="other_info_details" class="form-label">Other Information (if Yes) <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Other Information (if Yes)" name="other_info_details" id="other_info_details" rows="3"></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="key_achievements" class="form-label">Key achievements/impact  <span class="redastrick">*</span><br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Key achievements/impact" name="key_achievements" id="key_achievements" rows="3" required></textarea>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="case_study" class="form-label">Individual case study(if any)<br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="(if any)" name="case_study" id="case_study" rows="3"></textarea>
                                             <button class="btn btn-sm btn-success edit-item-btn" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg" style="margin-top: 10px;">View Order No. ई 1-01/2025/एक-2 डीटी dt. 19.04.2025</button>

                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div>
                                                <p class="fw-medium">As per State vide order No ई 1-01/2025/एक-2 डीटी dt. 19.04.2025, Charge Note Handed Over ?                                             <span class="redastrick">*</span></p>
                                                <div class="form-check mb-2">
                                                   <input class="form-check-input" type="radio" name="charge_note" value="Y" id="flexRadioDefault7" onclick="toggleDiv3(false)">
                                                   <label class="form-check-label" for="flexRadioDefault7">
                                                      Yes
                                                   </label>
                                                </div>
                                                <div class="form-check">
                                                   <input class="form-check-input" type="radio" name="charge_note" value="N" id="flexRadioDefault8" onclick="toggleDiv3(true)">
                                                   <label class="form-check-label" for="flexRadioDefault8">
                                                      No
                                                   </label>
                                                </div>
                                                <div class="form-check">
                                                   <input class="form-check-input" type="radio" name="charge_note" value="NA" id="flexRadioDefault9" checked="" onclick="toggleDiv3(false)">
                                                   <label class="form-check-label" for="flexRadioDefault9">
                                                   Not Applicable
                                                   </label>
                                                </div>
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6" id="infoDiv3">
                                          <div>
                                             <label for="remark" class="form-label">Remarks  (if No)<br><code>(Character cap: 5000.)</code></label>
                                             <textarea class="form-control" aria-label="With textarea" placeholder="Remarks (if No)" name="remark" id="remark" rows="3"></textarea>
                                          </div>
                                       </div>

                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="nodalDEpt" class="form-label">Video URL<br>
                                             <code>(Max: 2,048 KB)</code></label>
                                             <input type="url" class="form-control" placeholder="Enter Video URL (If Any)" id="video_url" name="video_url">
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="nodalDEpt" class="form-label">Presentation<br><code>(.pdf, .png, .doc, .jpg)
                                             Max: 2,048 KB</code></label>
                                             <input type="file" class="form-control" id="presentation" name="presentation" accept=".pdf,.png,.doc,.jpg">
                                          </div>
                                       </div>
                                       <div class="col-xxl-4 col-md-6">
                                          <div>
                                             <label for="nodalDEpt" class="form-label">Other Documents<br><code>(.pdf, .png, .doc, .jpg)
                                             Max: 2,048 KB</code></label>
                                             <input type="file" class="form-control" id="other_docs" name="other_docs" accept=".pdf,.png,.doc,.jpg">
                                          </div>
                                       </div>

                                    </div>
                                    <div class="align-items-center mt-4" style="text-align: center;">
                                          <button type="reset" class="btn btn-light btn-label previestab" data-previous="v-pills-bill-info-tab"><i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset </button> &nbsp;&nbsp;&nbsp;&nbsp;
                                          <button type="submit" class="btn btn-success btn-label right ms-auto nexttab nexttab" data-nexttab="v-pills-payment-tab"><i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit</button>
                                    </div>
                                 <!--end row-->
                                </form>
                            </div>
                              <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                 <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                       <div class="modal-header">
                                          <h5 class="modal-title" id="myLargeModalLabel">Order No. ई 1-01/2025/एक-2 डीटी dt. 19.04.2025</h5>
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
                        </div>
                    </div>
                  <!--end col-->
                  </div>

               </div>
               <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <footer class="footer">
               <div class="container-fluid">
                  <div class="row">
                     <div class="col-sm-6">
                        <script>document.write(new Date().getFullYear())</script> ©  Department of Good Governance and Convergence.
                     </div>
                     <div class="col-sm-6">
                        <div class="text-sm-end d-none d-sm-block">
                           Design & Develop by <a target="_blank" title="CHiPS, External Link that opens in a new window" href="https://chips.gov.in/">
                           <strong>CHiPS</strong></a>
                        </div>
                     </div>
                  </div>
               </div>
            </footer>
         </div>
         <!-- end main content-->
      </div>
      <!-- END layout-wrapper -->
      <!--start back-to-top-->
      <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
      <i class="ri-arrow-up-line"></i>
      </button>
      <!--end back-to-top-->
      <!--preloader-->
      <div id="preloader">
         <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
               <span class="visually-hidden">Loading...</span>
            </div>
         </div>
      </div>

      <!-- JAVASCRIPT -->
      <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
      <script src="{{ asset('admin-assets/libs/simplebar/simplebar.min.js')}}"></script>
      <script src="{{ asset('admin-assets/libs/node-waves/waves.min.js')}}"></script>
      <script src="{{ asset('admin-assets/libs/feather-icons/feather.min.js')}}"></script>
      <script src="{{ asset('admin-assets/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
      <script src="{{ asset('admin-assets/js/plugins.js')}}"></script>
      <!-- prismjs plugin -->
      <script src="{{ asset('admin-assets/libs/prismjs/prism.js')}}"></script>
      <script src="{{ asset('admin-assets/js/app.js')}}"></script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

      <script>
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

   </body>
</html>
