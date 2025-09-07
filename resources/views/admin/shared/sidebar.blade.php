<link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />

<div class="c-sidebar c-sidebar-dark c-sidebar-fixed c-sidebar-lg-show" id="sidebar">
    <div class="c-sidebar-brand d-lg-down-none">
        Task Manager
    </div>

    <ul class="c-sidebar-nav">
    

        {{-- Tasks --}}
        <li class="c-sidebar-nav-item {{ request()->is('tasks*') ? 'active' : '' }}">
            <a class="c-sidebar-nav-link" href="{{ route('tasks.index') }}">
                <span class="material-symbols-outlined c-sidebar-nav-icon"></span>
                Tasks
            </a>
        </li>


    </ul>

    <button class="c-sidebar-minimizer c-class-toggler" type="button"
            data-target="_parent" data-class="c-sidebar-minimized"></button>
</div>
