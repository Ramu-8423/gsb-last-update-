<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="index.html">
                <img alt="image" src="{{ asset('slider/icon.png') }}" class="header-logo" />
                <span class="logo-name">Admin</span>
            </a>
        </div>

     <ul class="sidebar-menu">
    <li class="menu-header text-danger">Sliders Details</li>

    <li class="dropdown">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <i class="fas fa-tachometer-alt text-info"></i><span>Dashboard</span>
        </a>
    </li>

    <li>
        <a class="nav-link" href="{{ route('sliders.create') }}">
            <i class="fas fa-plus-circle text-success"></i><span>Create Slider</span>
        </a>
    </li>
    <li>
        <a class="nav-link" href="{{ route('add_program') }}">
            <i class="fas fa-plus-circle text-success"></i><span>Create Program</span>
        </a>
    </li>

    <li>
        <a class="nav-link" href="{{ route('get_sliders') }}">
            <i class="fas fa-images text-danger"></i><span>Slider Table</span>
        </a>
    </li>

    <li class="menu-header text-danger">Media Details</li>

    <li>
        <a class="nav-link" href="{{ route('get_media') }}">
            <i class="fas fa-table text-warning"></i><span>Create Media</span>
        </a>
    </li>

    <li>
        <a class="nav-link" href="{{ route('media.table') }}">
            <i class="fas fa-table text-warning"></i><span>Media Table</span>
        </a>
    </li>

    <li>
        <a class="nav-link" href="{{ route('get_donation') }}">
            <i class="fas fa-donate text-success"></i><span>Donation Table</span>
        </a>
    </li>
     <li>
        <a class="nav-link" href="{{ route('contacts') }}">
            <i class="fas fa-users text-success"></i><span>Contacts/Feedback</span>
        </a>
    </li>
     <li class="menu-header text-danger">Skill Section</li>
     <li>
         <a class="nav-link" href="{{ route('skill') }}">
            <i class="fas fa-users text-success"></i><span>Skills</span>
        </a>
    </li>
     <li>
         <a class="nav-link" href="{{ route('skill_applications') }}">
            <i class="fas fa-users text-success"></i><span>Applications Form</span>
        </a>
    </li>

      <li>
         <a class="nav-link" href="{{ route('certificateSkills') }}">
            <i class="fas fa-users text-success"></i><span>Certificate</span>
        </a>
    </li>
  <li class="menu-header text-danger">Programs</li>
   <li>
  <a class="nav-link" href="{{ route('view_program') }}">
    <i class="fas fa-th-list text-danger"></i>
    <span>All Program</span>
  </a>
</li>
<li>
  <a class="nav-link" href="{{ route('add_program') }}">
    <i class="fas fa-folder-plus text-success"></i>
    <span>Add Program</span>
  </a>
	
	 <a class="nav-link" href="{{ route('change_password') }}">
    <i class="fas fa-folder-plus text-success"></i>
    <span>Change Password</span>
  </a>
</li>

  

</ul>

    </aside>

    <style>
    #sidebar-wrapper {
        max-height: 100vh;
        overflow-y: auto;
        scroll-behavior: smooth;
    }

    .active-sidebar-link {
        background-color: #e0f3ff !important;
        color: red !important;
        font-weight: bold;
        border-left: 3px solid #fc554c;
    }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar-wrapper');
        if (!sidebar) return;

        const scrollPos = sessionStorage.getItem('sidebar-scroll');
        if (scrollPos !== null) {
            sidebar.scrollTop = parseInt(scrollPos, 10);
        }
        sidebar.addEventListener('scroll', function() {
            sessionStorage.setItem('sidebar-scroll', sidebar.scrollTop);
        });
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const currentUrl = window.location.origin + window.location.pathname;
        document.querySelectorAll('.sidebar-menu a.nav-link').forEach(link => {
            if (link.href === currentUrl) {
                link.classList.add('active-sidebar-link');
                const icon = link.querySelector('i');
                if (icon) {
                    icon.style.color = '#007bff';
                }
            }
        });
    });
    </script>
</div>