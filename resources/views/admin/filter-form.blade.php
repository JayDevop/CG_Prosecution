<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
   <head>
      <meta charset="utf-8" />
      <title>Innovation Forms | Chhattisgarh Innovation Portal (CIP)</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
      <meta content="Themesbrand" name="author" />
      <!-- App favicon -->
      <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico')}}">
      <link href="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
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
      <style>
         .h2_head{
         margin-top: 20px;
         font-weight: 700;
         font-size: 23px;
         color: #12285f;
         }
      </style>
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
                     <h2 class="h2_head">Chhattisgarh Innovation Portal (CIP)</h2>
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
                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">User</span>
                        <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Founder</span>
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
                           <h4 class="mb-sm-0">Innovation Reports</h4>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="card">
                           <div class="card-header">
                              <h4 class="card-title mb-0">Innovation Report</h4>
                           </div>
                           <!-- end card header -->
                           <div class="card-body">
                              <div class="listjs-table" id="customerList">
                                 <div class="row g-4 mb-3">
                                    <div class="col-sm">
                                       <div class="d-flex justify-content-sm-end">
                                          <div class="search-box ms-2">
                                             <input type="text" class="form-control search" placeholder="Search...">
                                             <i class="ri-search-line search-icon"></i>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table-nowrap table-bordered" id="customerTable">
                                       <thead class="table-light">
                                          <tr>
                                             <th class="sort" data-sort="customer_name" style="width: 7%">S.No.</th>
                                             <th class="sort" data-sort="email"  style="width: 15%">Innovation Title</th>
                                             <th class="sort" data-sort="phone" style="width: 15%">District</th>
                                             <th class="sort" data-sort="date" style="width: 15%">Nodal Dept of Innovation &nbsp;&nbsp;&nbsp;&nbsp;</th>
                                             <th class="sort" data-sort="phone" style="width: 15%">Videos</th>
                                             <th class="sort" data-sort="phone" style="width: 15%">Presentation</th>
                                             <th class="sort" data-sort="phone" style="width: 15%">Other Documents</th>
                                             <th class="sort" data-sort="action"  style="width: 8%">Action &nbsp;&nbsp;&nbsp;&nbsp;</th>
                                          </tr>
                                       </thead>
                                       <tbody class="list form-check-all">
                                          <tr>
                                             <td class="id" style="display:none;"><a href="javascript:void(0);" class="fw-medium link-primary">#VZ2101</a></td>
                                             <td class="customer_name" >1</td>
                                             <td class="customer_name text-wrap">लखपति दीदी उद्दमिता विकास से ग्रामीण महिलाओं का आर्थिक स्वाबलंबन	</td>
                                             <td class="email">Balod</td>
                                             <td class="phone text-wrap">पंचायत एवं ग्रामीण विकास विभाग जिला पंचायत कोरिया छ. ग.</td>
                                             <td class="email"><a href="#" style="text-decoration: underline;">Link Url</a></td>
                                             <td class="email"><a href="#" style="text-decoration: underline;">Link Url</a></td>
                                             <td class="email"><a href="#" style="text-decoration: underline;">Link Url</a></td>
                                             <td>
                                                <div class="d-flex gap-2">
                                                   <div class="edit">
                                                      <button class="btn btn-sm btn-success edit-item-btn" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg">View</button>
                                                   </div>
                                                   <!-- <div class="remove">
                                                      <button class="btn btn-sm btn-danger remove-item-btn" data-bs-toggle="modal" data-bs-target="#deleteRecordModal">Remove</button>
                                                      </div> -->
                                                </div>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                    <div class="noresult" style="display: none">
                                       <div class="text-center">
                                          <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px"></lord-icon>
                                          <h5 class="mt-2">Sorry! No Result Found</h5>
                                          <p class="text-muted mb-0">We've searched more than 150+ Orders We did not find any orders for you search.</p>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="d-flex justify-content-end">
                                    <div class="pagination-wrap hstack gap-2">
                                       <a class="page-item pagination-prev disabled" href="javascrpit:void(0)">
                                       Previous
                                       </a>
                                       <ul class="pagination listjs-pagination mb-0"></ul>
                                       <a class="page-item pagination-next" href="javascrpit:void(0)">
                                       Next
                                       </a>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- end card -->
                        </div>
                        <!-- end col -->
                     </div>
                     <!-- end col -->
                  </div>
                  <!-- end row -->
                  <style>
                     .fieldName{
                     flex: 0 0 40%;
                     text-align: left;
                     color: #012a53;
                     font-size: 14px;
                     }
                     .colon{
                     flex: 0 0 5%;
                     text-align: center;
                     color: #012a53;
                     }
                     .fieldValue{
                     flex: 1;
                     text-align: left;
                     color: #012A53;
                     font-size: 14px;
                     font-weight: 500;
                     }
                     .modal-header{
                     box-shadow: 0 0 12px -6px rgba(0, 0, 0, 0.3);
                     }
                     .modal-footer{
                     box-shadow: 0 0 12px -6px rgba(0, 0, 0, 0.3);
                     }
                  </style>
                  <!--  Large modal example -->
                  <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                     <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                           <div class="modal-header">
                              <h5 class="modal-title" id="myLargeModalLabel">Record Details</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                           </div>
                           <div class="modal-body">
                              <div style="display: flex; flex-direction: column; gap: 10px;">
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Innovation Title</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">लखपति दीदी उद्दमिता विकास से ग्रामीण महिलाओं का आर्थिक स्वाबलंबन </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Nodal Officer for Innovation</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">CEO Zila Panchayat</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">District</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">Balod </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Nodal Dept of Innovation</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">पंचायत एवं ग्रामीण विकास विभाग जिला पंचायत कोरिया छ. ग.</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Problem Addressed</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">जिले के ग्रामीण क्षेत्रों में निवासरत ग्रामीण महिलाओं के पास आजीवका के साधन न होने के कारण उनका सामाजिक और आर्थिक विकास नहीं हो पा रहा था | जबकि महिलाएं समाज विकास कि अहम् कड़ी है, जिंके विकास के बिना एक विकसित समाज कि कल्पना नहीं कि जा सकती है |</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Existing situation before the innovation</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">जिले में लगभग 33529 महिलाये है, जिनके पास घर कि खेती बाड़ी और गृह कार्य के आलावा अन्य कोई भी काम नहीं था | जिससे सामान्य रूप से महिलाये अपनी आर्थिक जरूरतों के लिए पुरुषों पर ही आधारित  रहती थी | और समाज कि मुख्य धरा से अलग रहती थी |</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Innovation Detail</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">"कोरिया जिले में दीन-दयाल अन्त्योदय योजना राष्ट्रीय ग्रामीण आजिविका मिशन बिहान योजना अंतर्गत महिला स्व-सहायता समूहों को विभिन्न आजीविका गतिविधियों से जोड़ कर उनको  आर्थिक रूप से शसक्त बनाया गया है | जिससे समाज में महिलाओं का सम्मान तो बढ़ा ही है साथ ही एक नयी पहचान मिली है जिसे लखपति दीदी कहते है |
                                       लखपति दीदी से तात्पर्य है कि महिला कि आय वार्षिक 1 लाख रूपये या उससे अधिक हो एवं महिला के द्वारा की जा रही आजीविका गतिविधि समाज के लिए प्रेरणा बने जिससे और भी महिलाएं प्रेरित होकर आगे आये और अपना जीवन सवाँरे | कोरिया जिले में मुख्यमंत्री जी के प्रयासों को साकार रूप देने के लिए भरसक प्रयास किये जा रहे है | महिला स्व-सहायता समूहों के संस्थागत विकास के साथ उनको बैंक से अधिक ऋण दिलवाना, आजीविका मूलक प्रसिक्षण करवाना, और नए-नए आजीविका संसाधनों  से जोड़ने का कार्य जारी है | गत एक वर्ष में कुल 1760 समूहों का बैंक लिंकेज कर 43 करोड़ से अधिक की लोन राशि समूहों को बैंक द्वारा प्रदाय प्रदाय कि गयी है, जिससे अब तक 5970 महिलाओं को सीधे रोजगार से जोड़कर लखपति दीदी कि श्रेणी में लाया गया है | समूह कि महिलाये जिले में बढचढ कर उद्दमिता को प्रदर्शित कर रही है, उदाहरण स्वरुप कोरिया मिल्लेट्स कैफ़े सञ्चालन, बाज़ार सञ्चालन, प्रोसेसिंग सेण्टर का सञ्चालन, टेराकोटा उत्पाद निर्माण, मशाला उत्पादन, सुगन्धित चावल प्रोसेसिंग आदि कई गतिविधियों का क्रियान्वयन सफलता पूर्वक किया जा रहा है |"
                                    </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Business Process Re-engineering or Legal Changes involved</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue"> Yes </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Details</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">दीन-दयाल अन्त्योदय योजना राष्ट्रीय ग्रामीण आजिविका मिशन बिहान योजना का मुख्य उद्देश्य है कि महिलाओं का संस्थागत विकास् करके उन्हें वित्तीय सहायता प्रदाय कर आजीविका से जोड़ना है | आजीविका से जोड़ने हेतु योजना के अन्दर ही विभिन्न मदों से ऋण सुविधा प्रदाय कि जाती है जिसमे चक्रीय निधि RF , सामुदायिक निवेश निधि CIF, बैंक लोन, Start-up Village entrepreneurship (SVEP), मुद्रा लोन आदि है | साथ ही आजीविका मूलक प्रसिक्षण जैसे मशरूम उत्पादन, मशाला आचार, बड़ी पापड, ब्यूटी पार्लर, बकरी पालन , मुर्गी पालन आदि प्रदाय किये जाते है जिससे महिलाये कौशल में दक्ष होकर आजीविका गतिविधियाँ कर रही है |</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Outcomes</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">कोरिया जिले में गत एक वर्ष में  387 समूहों को 2 करोड़ 32 लाख से अधिक राशि सामुदायिक निवेश निधि के रूप में लोन एवं SVEP योजना से 1159 समूह सदस्यों को 60 लाख से अधिक राशि का ऋण प्रदाय किया गया है | इसके आलावा बैंकों से 1797 समूहों को 43 करोड़ से अधिक कि राशि का लोन प्रदाय किया गया है जिससे महिलाये विभिन्न प्रकार कि आजीविका गतिविधयां कर रही है | बैंक से लोन कि प्रक्रिया को आसन बनाने के लिए जिला प्रशासन कि मदद से जिला स्तरीय मेगा बैंक लिंकेज कैंप को भी आयोजित किया गया जिसमे शासन के सभी योजनाओं अंतर्गत वित्तीय सहायता परदान की गयी |</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Citizen Centricity</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">समूह कि महिलाएं आगे आ कर अपनी आर्थिक स्थिति को मजबूत बन सके इसके लिए उनका कौशल प्रसिक्षण होना अनिवार्य है इसी तर्ज पर इस वर्ष विभिन्न प्रकार के आजीविका मूलक प्रसिक्षण का आयोजन किया गया | कुल 200 से अधिक महिलाओं को विभिन्न क्षेत्रों जैसे बकरी पालन , मुर्गी पालन, मशरूम उत्पादन, सिलाई मशीन , वित्तीय साक्षरता , कृषि उद्दमी आदि प्रसिक्षण RSETI, KVK, और लाइवलीहुड कॉलेज के माध्यम से करवाए गए है </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Financial outlay</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">7820</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Cost Saving from the project</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">4856</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Lesson Learnt</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">महिला स्व-सहायता समूह कि महिलाओं के सर्वांगीण विकास करने में सक्षम है | योजना में ज्यादा से ज्यादा आर्थिक सहायता प्रदान की जा रही है, परिणाम स्वरूप महिलाये अब लखपति दीदी के नाम से समाज में जानी जा रही है | और उनका मान सम्मान बढ़ता जा रहा है  </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Replicable</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue"> Yes </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Replicable Details if yes</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">उक्त कार्य को देश के सभी ग्रामीण क्षेत्रों में किया जाना चाहिए जिससे महिलाओं का आर्थिक विकास हो सके </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Replication Strategy for state</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">आजीविका से जोड़ने हेतु योजना के अन्दर ही विभिन्न मदों से ऋण सुविधा प्रदाय कि जाती है जिसमे चक्रीय निधि RF , सामुदायिक निवेश निधि CIF, बैंक लोन, Start-up Village entrepreneurship (SVEP), मुद्रा लोन आदि है | साथ ही आजीविका मूलक प्रसिक्षण जैसे मशरूम उत्पादन, मशाला आचार, बड़ी पापड, ब्यूटी पार्लर, बकरी पालन , मुर्गी पालन आदि प्रदाय किये जाते है जिससे महिलाये कौशल में दक्ष होकर आजीविका गतिविधियाँ कर सकती है </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Any other information relevant to the innovation</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue"> No </div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Key achievements impact</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">.</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Individual case study</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">जिले में बिहान योजना से वर्तमान 1 वर्ष में आजीविका के क्षेत्र में बहुत ही सफल कार्य किये गए है | प्रमुख कार्यों में समूह कि महिलाओं द्वारा कोरिया मिलेट्स कैफ़े का सञ्चालन सफलता की नयी उचाईयों को छू रहा है | कैफ़े में काम करने वाली सभी 37 दीदियाँ लखपति कि श्रेणी में आ चुकी है | कैफ़े कि प्रमुख संचालनकर्ता हीना खान केंद्र स्तर पर माननीय प्रधानमंत्री जी से भेट कर अपना अनुभव साझा कर चुकी है | वर्तमान में कैफ़े के द्वारा 1 करोड़ 20 लाख से अधिक का ब्योसाय किया जा चूका है, जिसमे 30 लाख से अधिक का लाभ महिलाओं द्वारा गत एक वर्ष में अर्जित किया गया है | इसके आलावा बिहान दीदियों द्वारा विभिन्न प्रकार की आजीविका गतिविधियों का सञ्चालन किये जा रहा है जिसमे माशाला, आचार, बड़ी,पापड, चावल, दाल, टेराकोटा, सब्जी उत्पादन आदि कार्य किये जा रहे है</div>
                                 </div>
                                 <div style="display: flex; padding: 5px 0;">
                                    <div class="fieldName">Other Documents</div>
                                    <div class="colon">:</div>
                                    <div class="fieldValue">
                                       <a href="{{ asset('admin-assets/docs/1.pdf')}}" download style="color: #bb8943; text-decoration: none;">NRLM 1 Year 2_compressed.pdf</a>
                                    </div>
                                 </div>
                              </div>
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
                  <!-- /.modal -->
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
      <script src="{{ asset('admin-assets/libs/list.js/list.min.js')}}"></script>
      <script src="{{ asset('admin-assets/libs/list.pagination.js/list.pagination.min.js')}}"></script>
      <!-- listjs init -->
      <script src="{{ asset('admin-assets/js/pages/listjs.init.js')}}"></script>
      <!-- Sweet Alerts js -->
      <script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>
   </body>
</html>
