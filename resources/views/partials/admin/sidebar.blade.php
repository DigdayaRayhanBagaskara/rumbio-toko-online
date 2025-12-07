 <!-- ======= Sidebar ======= -->
 <aside id="sidebar" class="sidebar">

     <ul class="sidebar-nav" id="sidebar-nav">

         <li class="nav-item">
             <a class="nav-link {{ Request::is('administrator') ? '' : 'collapsed' }} "
                 href=" {{ route('product.admin') }} ">
                 <i class="bi bi-grid"></i>
                 <span>Product</span>
             </a>
         </li><!-- End Dashboard Nav -->
         <li class="nav-item">
             <a class="nav-link {{ Request::is('administrator/profile*') ? '' : 'collapsed' }} "
                 href=" {{ route('profile.admin') }} ">
                 <i class="bi bi-person"></i>
                 <span>Profile</span>
             </a>
         </li><!-- End Profile Page Nav -->
         <li class="nav-item">
             <a class="nav-link collapsed text-danger" href=" {{ route('logout.auth') }} ">
                 <i class="bi bi-box-arrow-in-left text-danger"></i>
                 <span>Log Out</span>
             </a>
         </li><!-- End Profile Page Nav -->



 </aside><!-- End Sidebar-->
