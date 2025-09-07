<header class="c-header c-header-light c-header-fixed c-header-with-subheader">
    <button class="c-header-toggler c-class-toggler d-lg-none mfe-auto" type="button" data-target="#sidebar" data-class="c-sidebar-show">
        <svg class="c-icon c-icon-lg">
        <use xlink:href="{{url('assets/vendors/@coreui/icons/svg/free.svg#cil-menu')}}"></use>
        </svg>
    </button>

    <button class="c-header-toggler c-class-toggler mfs-3 d-md-down-none" type="button" data-target="#sidebar" data-class="c-sidebar-lg-show" responsive="true">
        <svg class="c-icon c-icon-lg">
        <use xlink:href="{{url('assets/vendors/@coreui/icons/svg/free.svg#cil-menu')}}"></use>
        </svg>
    </button>
    <ul class="c-header-nav d-md-down-none">
        <li class="px-3 c-header-nav-item"><a class="c-header-nav-link" href="{{route('tasks.index')}}">Tasks</a></li>
    </ul>
    <div class="ml-auto mr-4 c-header-nav">

    <ul class="ml-auto mr-4 c-header-nav">
        <li class="c-header-nav-item dropdown"><a class="c-header-nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
            <div class="c-avatar"><img class="c-avatar-img" src="{{url('assets/admin/img/avatars/avatar.png')}}" alt="user@email.com"></div>
        </a>
        <div class="pt-0 dropdown-menu dropdown-menu-right">

            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                <svg class="mr-2 c-icon">
                    <use xlink:href="{{url('assets/vendors/@coreui/icons/svg/free.svg#cil-user')}}"></use>
                </svg>
                Profile
            </a>

            {{-- <a class="dropdown-item" href="{{url('admin/settings')}}">
            <svg class="mr-2 c-icon">
                <use xlink:href="{{url('assets/vendors/@coreui/icons/svg/free.svg#cil-settings')}}"></use>
            </svg> Settings</a> --}}


            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                  style="display: none;">
                {{ csrf_field() }}
            </form>


            <a onclick="event.preventDefault();document.getElementById('logout-form').submit();"
               class="dropdown-item" href="{{route('logout')}}">
            <svg class="mr-2 c-icon">
                <use xlink:href="{{url('assets/vendors/@coreui/icons/svg/free.svg#cil-account-logout')}}"></use>
            </svg> Logout</a>
        </div>
        </li>
    </ul>
</div>

    <div class="px-3 c-subheader">
        <ol class="m-0 border-0 breadcrumb">
        <li class="breadcrumb-item">Home</li>
        @yield('pre-page')
        <li class="breadcrumb-item active">@yield('page-title')</li>

        </ol>
    </div>
</header>
