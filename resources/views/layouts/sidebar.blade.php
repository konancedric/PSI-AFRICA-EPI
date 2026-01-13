<!DOCTYPE html>
<html class="light" lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>University Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0d7ff2",
                        "background-light": "#f5f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24
        }

        .sidebar-expanded {
            width: 16rem;
        }

        .sidebar-collapsed {
            width: 5rem;
        }

        .sidebar-text {
            transition: opacity 0.3s, width 0.3s, transform 0.3s;
            white-space: nowrap;
        }

        .sidebar-collapsed .sidebar-text {
            opacity: 0;
            width: 0;
            transform: translateX(-10px);
        }

        .sidebar-logo {
            transition: opacity 0.3s, transform 0.3s;
        }

        .sidebar-collapsed .sidebar-logo {
            opacity: 0;
            transform: scale(0.8);
            position: absolute;
            pointer-events: none;
        }

        .toggle-button {
            transition: transform 0.3s;
        }

        .sidebar-collapsed .toggle-button-expanded {
            opacity: 0;
            position: absolute;
        }

        .sidebar-expanded .toggle-button-collapsed {
            opacity: 0;
            position: absolute;
        }

        .content-expanded {
            margin-left: 16rem;
        }

        .content-collapsed {
            margin-left: 5rem;
        }

        /* Submenu styles */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .submenu.open {
            max-height: 500px;
        }

        .chevron {
            transition: transform 0.3s;
        }

        .chevron.rotated {
            transform: rotate(180deg);
        }

        .sidebar-collapsed .chevron {
            display: none;
        }

        /* Tooltip styles */
        .tooltip {
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            margin-left: 0.5rem;
            background-color: #1f2937;
            color: white;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
            z-index: 50;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .tooltip::before {
            content: '';
            position: absolute;
            right: 100%;
            top: 50%;
            transform: translateY(-50%);
            border: 6px solid transparent;
            border-right-color: #1f2937;
        }

        .sidebar-collapsed .menu-item:hover .tooltip {
            opacity: 1;
        }

        .sidebar-expanded .tooltip {
            display: none;
        }

        .sidebar-collapsed .menu-toggle:hover .tooltip {
            opacity: 0;
        }

        /* Submenu tooltip - different positioning */
        .submenu-tooltip {
            position: fixed;
            background-color: #1f2937;
            color: white;
            padding: 0.5rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
            z-index: 100;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            min-width: 150px;
        }

        .submenu-tooltip.show {
            opacity: 1;
        }

        .sidebar-collapsed .menu-item:hover .submenu-tooltip {
            opacity: 0;
        }

        .header-container {
            transition: all 0.3s ease;
        }

        .sidebar-collapsed .header-container {
            justify-content: center;
        }

        /* Scrollbar styles - Hidden */
        .menu-scroll {
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
        }

        .menu-scroll::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari, Opera */
        }

        .sidebar-collapsed .submenu {
            display: none;
        }

        /* Active state styles */
        .menu-item.active,
        .menu-toggle.active {
            background-color: rgba(13, 127, 242, 0.1);
            color: #0d7ff2;
        }

        .dark .menu-item.active,
        .dark .menu-toggle.active {
            background-color: rgba(13, 127, 242, 0.2);
            color: white;
        }

        .menu-item.active p,
        .menu-toggle.active p {
            font-weight: 600;
        }

        .submenu a.active {
            background-color: rgba(13, 127, 242, 0.1);
            color: #0d7ff2;
            font-weight: 500;
        }

        .dark .submenu a.active {
            background-color: rgba(13, 127, 242, 0.15);
            color: #60a5fa;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display">
    <div class="relative flex min-h-screen w-full flex-col group/design-root overflow-x-hidden">
        <div class="flex">
            <!-- Sidebar -->
            <div id="sidebar"
                class="fixed h-full sidebar-expanded bg-white dark:bg-background-dark shadow-lg z-10 p-4 transition-all duration-300 flex flex-col">
                <!-- Logo et Toggle Button -->
                <div class="header-container flex items-center justify-between mb-6 relative flex-shrink-0">
                    <div class="flex items-center gap-3 sidebar-logo">
                        <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-12"
                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAF63VGgGNiy0YJ2gLrxsgUWdcKKdpaMrBAtktpeVVANPF9JfomVMkXfW7Snojb-UiYbA9NFkT66UiOJtd304kMxznWo24ZNGuJv1iM_lcmoko2CP6-kGu-iIr4ILOXXon7zgst0rfFBvxD_AX4dXa7xsFLhDRMOexKuWqbXiwnVfE_LsOWXgnoRyIIaeo6YnIr2esSODuPepXfBu8VFAvIjNKIZWViQ31rrQgwRZcEoekl-97907gmaoZDN3aWLwc-Coynt2CG1uk");'>
                        </div>
                        <div class="flex flex-col">
                            <h1 class="text-gray-900 dark:text-white text-lg font-bold">
                                {{ Auth::user()->getRoleNames()->first() }}</h1>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ Auth::user()->name }}</p>
                        </div>
                    </div>
                    <button id="toggleSidebar"
                        class="toggle-button text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                        <span class="material-symbols-outlined toggle-button-expanded">menu</span>
                        <span class="material-symbols-outlined toggle-button-collapsed">menu_open</span>
                    </button>
                </div>

                <!-- Menu Items avec scroll -->
                <div class="menu-scroll flex-1 overflow-y-auto overflow-x-hidden pr-2 -mr-2">
                    <div class="flex flex-col gap-1">
                        <!-- Home -->
                        <a class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 relative active"
                            href="{{ route('dashboard') }}">
                            <span class="material-symbols-outlined">home</span>
                            <p class="text-base font-medium sidebar-text">Accueil</p>
                            <span class="tooltip">Accueil</span>
                        </a>

                        <!-- Students avec sous-menu -->
                        <div class="menu-group">
                            <button
                                class="menu-item menu-toggle flex items-center justify-between w-full px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined">groups</span>
                                    <p class="text-base font-medium sidebar-text">Etudiants</p>
                                </div>
                                <span class="material-symbols-outlined chevron sidebar-text text-sm">expand_more</span>
                                <span class="tooltip">Etudiants</span>
                            </button>
                            <div class="submenu ml-11 mt-1">
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="{{ route('students.create') }}">
                                    <span class="material-symbols-outlined text-base">person_add</span>
                                    <span class="sidebar-text">Ajouter un edtudiant</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="{{ route('students.index') }}">
                                    <span class="material-symbols-outlined text-base">list</span>
                                    <span class="sidebar-text">Liste des étudiants</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">badge</span>
                                    <span class="sidebar-text">Insciption</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">payments</span>
                                    <span class="sidebar-text">Listes des inscriptions</span>
                                </a>
                            </div>
                        </div>

                        <!-- Professors avec sous-menu -->
                        <div class="menu-group">
                            <button
                                class="menu-item menu-toggle flex items-center justify-between w-full px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined">work</span>
                                    <p class="text-base font-medium sidebar-text">Professors</p>
                                </div>
                                <span class="material-symbols-outlined chevron sidebar-text text-sm">expand_more</span>
                                <span class="tooltip">Professors</span>
                            </button>
                            <div class="submenu ml-11 mt-1">
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">person_add</span>
                                    <span class="sidebar-text">Add Professor</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">list</span>
                                    <span class="sidebar-text">All Professors</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">event</span>
                                    <span class="sidebar-text">Availability</span>
                                </a>
                            </div>
                        </div>

                        <!-- Courses avec sous-menu -->
                        <div class="menu-group">
                            <button
                                class="menu-item menu-toggle flex items-center justify-between w-full px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined">menu_book</span>
                                    <p class="text-base font-medium sidebar-text">Courses</p>
                                </div>
                                <span class="material-symbols-outlined chevron sidebar-text text-sm">expand_more</span>
                                <span class="tooltip">Courses</span>
                            </button>
                            <div class="submenu ml-11 mt-1">
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">add_circle</span>
                                    <span class="sidebar-text">Add Course</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">view_list</span>
                                    <span class="sidebar-text">All Courses</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">category</span>
                                    <span class="sidebar-text">Categories</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">assignment</span>
                                    <span class="sidebar-text">Assignments</span>
                                </a>
                            </div>
                        </div>

                        <!-- Grades -->
                        <a class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative"
                            href="#">
                            <span class="material-symbols-outlined">school</span>
                            <p class="text-base font-medium sidebar-text">Grades</p>
                            <span class="tooltip">Grades</span>
                        </a>

                        <!-- Schedule avec sous-menu -->
                        <div class="menu-group">
                            <button
                                class="menu-item menu-toggle flex items-center justify-between w-full px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined">calendar_month</span>
                                    <p class="text-base font-medium sidebar-text">Schedule</p>
                                </div>
                                <span class="material-symbols-outlined chevron sidebar-text text-sm">expand_more</span>
                                <span class="tooltip">Schedule</span>
                            </button>
                            <div class="submenu ml-11 mt-1">
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">today</span>
                                    <span class="sidebar-text">Daily View</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">view_week</span>
                                    <span class="sidebar-text">Weekly View</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">event_note</span>
                                    <span class="sidebar-text">Manage Events</span>
                                </a>
                            </div>
                        </div>

                        <!-- Library avec sous-menu -->
                        <div class="menu-group">
                            <button
                                class="menu-item menu-toggle flex items-center justify-between w-full px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined">local_library</span>
                                    <p class="text-base font-medium sidebar-text">Library</p>
                                </div>
                                <span class="material-symbols-outlined chevron sidebar-text text-sm">expand_more</span>
                                <span class="tooltip">Library</span>
                            </button>
                            <div class="submenu ml-11 mt-1">
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">auto_stories</span>
                                    <span class="sidebar-text">Books</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">bookmark</span>
                                    <span class="sidebar-text">Borrowed</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">history</span>
                                    <span class="sidebar-text">History</span>
                                </a>
                            </div>
                        </div>

                        <!-- Attendance -->
                        <a class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative"
                            href="#">
                            <span class="material-symbols-outlined">fact_check</span>
                            <p class="text-base font-medium sidebar-text">Attendance</p>
                            <span class="tooltip">Attendance</span>
                        </a>

                        <!-- Reports -->
                        <a class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative"
                            href="#">
                            <span class="material-symbols-outlined">analytics</span>
                            <p class="text-base font-medium sidebar-text">Reports</p>
                            <span class="tooltip">Reports</span>
                        </a>

                        <!-- Settings avec sous-menu -->
                        <div class="menu-group">
                            <button
                                class="menu-item menu-toggle flex items-center justify-between w-full px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 relative">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined">settings</span>
                                    <p class="text-base font-medium sidebar-text">Settings</p>
                                </div>
                                <span class="material-symbols-outlined chevron sidebar-text text-sm">expand_more</span>
                                <span class="tooltip">Settings</span>
                            </button>
                            <div class="submenu ml-11 mt-1">
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">person</span>
                                    <span class="sidebar-text">Profile</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">security</span>
                                    <span class="sidebar-text">Security</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">notifications</span>
                                    <span class="sidebar-text">Notifications</span>
                                </a>
                                <a class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-sm"
                                    href="#">
                                    <span class="material-symbols-outlined text-base">palette</span>
                                    <span class="sidebar-text">Appearance</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logout -->
                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 flex-shrink-0">
                    <a class="menu-item flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 relative"
                        href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                        <span class="material-symbols-outlined">logout</span>
                        <p class="text-base font-medium sidebar-text">Logout</p>
                        <span class="tooltip">Logout</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            </div>

            <!-- Main Content -->
            <main id="mainContent" class="flex-1 p-4 md:p-8 content-expanded w-full max-w-full overflow-x-hidden">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleBtn = document.getElementById('toggleSidebar');
        const menuToggles = document.querySelectorAll('.menu-toggle');

        // Toggle sidebar
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('sidebar-expanded');
            sidebar.classList.toggle('sidebar-collapsed');
            mainContent.classList.toggle('content-expanded');
            mainContent.classList.toggle('content-collapsed');
        });

        // Handle submenu toggles
        menuToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const menuGroup = toggle.closest('.menu-group');
                const submenu = menuGroup.querySelector('.submenu');
                const chevron = toggle.querySelector('.chevron');

                // Close other open submenus
                document.querySelectorAll('.submenu.open').forEach(openSubmenu => {
                    if (openSubmenu !== submenu) {
                        openSubmenu.classList.remove('open');
                        const otherChevron = openSubmenu.closest('.menu-group').querySelector(
                            '.chevron');
                        if (otherChevron) otherChevron.classList.remove('rotated');
                    }
                });

                // Toggle current submenu
                submenu.classList.toggle('open');
                chevron.classList.toggle('rotated');
            });
        });

        // Handle active state for menu items
        document.querySelectorAll('.menu-item, .menu-toggle, .submenu a').forEach(item => {
            item.addEventListener('click', function(e) {
                // Remove active class from all items
                document.querySelectorAll('.menu-item, .menu-toggle, .submenu a').forEach(el => {
                    el.classList.remove('active');
                });

                // Add active class to clicked item
                this.classList.add('active');

                // If it's a submenu item, also activate the parent
                if (this.closest('.submenu')) {
                    const parentToggle = this.closest('.menu-group').querySelector('.menu-toggle');
                    if (parentToggle) {
                        parentToggle.classList.add('active');
                    }
                }
            });
        });

        // Handle hover tooltips for collapsed sidebar with submenus
        const menuItems = document.querySelectorAll('.menu-item');
        let submenuTooltip = null;

        menuItems.forEach(item => {
            if (item.classList.contains('menu-toggle')) {
                item.addEventListener('mouseenter', function(e) {
                    if (sidebar.classList.contains('sidebar-collapsed')) {
                        const menuGroup = this.closest('.menu-group');
                        const submenu = menuGroup.querySelector('.submenu');

                        if (submenu) {
                            // Create tooltip with submenu items
                            submenuTooltip = document.createElement('div');
                            submenuTooltip.className = 'submenu-tooltip show';

                            const submenuLinks = submenu.querySelectorAll('a');
                            submenuLinks.forEach(link => {
                                const linkClone = link.cloneNode(true);
                                linkClone.className =
                                    'flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 text-white';
                                submenuTooltip.appendChild(linkClone);
                            });

                            document.body.appendChild(submenuTooltip);

                            const rect = this.getBoundingClientRect();
                            submenuTooltip.style.left = rect.right + 10 + 'px';
                            submenuTooltip.style.top = rect.top + 'px';
                        }
                    }
                });

                item.addEventListener('mouseleave', function() {
                    if (submenuTooltip) {
                        submenuTooltip.remove();
                        submenuTooltip = null;
                    }
                });
            }
        });
    </script>
</body>

</html>
