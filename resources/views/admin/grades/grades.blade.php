<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>University Grade Management</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <script>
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
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
</head>

<body class="font-display">
    <div
        class="relative flex min-h-screen w-full flex-col bg-background-light group/design-root overflow-x-hidden">
        <div class="flex h-full grow">
            <aside
                class="flex flex-col w-64 bg-white border-r border-gray-200 p-4 shrink-0">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10"
                        data-alt="University logo placeholder"
                        style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC4e85DCqgTQmPfmRe2hmB4N1hcp8FWHOihinKUeIdA4eqZF1cAe4aoC27UCpJtHfQL0u3m3co2o20qi3-uCfM8CW3Jny4tFhv4snebpOh7340XViVerTdgoiItffkrA7sTICbp9_hlg_ydbfqJa5_G5tZiyUQetA1SacOLflKWi78DL4r33OOmMZnyHNcSu1jU-57HNRHqxtKAGWtw_P5JFquUg19E3d_xPTbpW3CQ2T3tsAu2KKO8DxPH9b3y-qxsvrLqoVccWxg");'>
                    </div>
                    <div class="flex flex-col">
                        <h1 class="text-gray-900 text-base font-medium leading-normal">University</h1>
                        <p class="text-gray-500 text-sm font-normal leading-normal">Management</p>
                    </div>
                </div>
                <nav class="flex flex-col gap-2">
                    <a class="flex items-center gap-3 px-3 py-2 text-gray-500 hover:bg-gray-100 rounded-lg"
                        href="#">
                        <span class="material-symbols-outlined">home</span>
                        <p class="text-sm font-medium">Home</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-gray-500 hover:bg-gray-100 rounded-lg"
                        href="#">
                        <span class="material-symbols-outlined">groups</span>
                        <p class="text-sm font-medium">Students</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-gray-500 hover:bg-gray-100 rounded-lg"
                        href="#">
                        <span class="material-symbols-outlined">person</span>
                        <p class="text-sm font-medium">Professors</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-gray-500 hover:bg-gray-100 rounded-lg"
                        href="#">
                        <span class="material-symbols-outlined">book</span>
                        <p class="text-sm font-medium">Courses</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-primary bg-primary/10 rounded-lg"
                        href="#">
                        <span class="material-symbols-outlined">school</span>
                        <p class="text-sm font-medium">Grades</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-gray-500 hover:bg-gray-100 rounded-lg"
                        href="#">
                        <span class="material-symbols-outlined">calendar_today</span>
                        <p class="text-sm font-medium">Schedule</p>
                    </a>
                </nav>
                <a class="flex items-center gap-3 px-3 py-2 mt-auto text-gray-500 hover:bg-gray-100 rounded-lg"
                    href="#">
                    <span class="material-symbols-outlined">settings</span>
                    <p class="text-sm font-medium">Settings</p>
                </a>
            </aside>
            <main class="flex-1 p-8">
                <div class="max-w-7xl mx-auto">
                    <header class="flex flex-wrap justify-between items-center gap-4 mb-8">
                        <h1
                            class="text-4xl font-black leading-tight tracking-[-0.033em] text-gray-900 min-w-72">
                            Manage Grades</h1>
                        <button
                            class="flex min-w-[84px] items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] shadow-lg shadow-primary/30 hover:shadow-xl hover:shadow-primary/40 transition-shadow">
                            <span class="truncate">Add New Grade</span>
                        </button>
                    </header>
                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <div class="mb-4">
                            <label class="flex flex-col min-w-40 h-12 w-full max-w-lg">
                                <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                                    <div
                                        class="text-gray-500 flex bg-gray-100 items-center justify-center pl-4 rounded-l-lg border-r-0">
                                        <span class="material-symbols-outlined">search</span>
                                    </div>
                                    <input
                                        class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-lg text-gray-900 focus:outline-0 focus:ring-2 focus:ring-primary focus:ring-opacity-50 border-none bg-gray-100 h-full placeholder:text-gray-500 px-4 text-base font-normal leading-normal"
                                        placeholder="Search by student name or course..." value="" />
                                </div>
                            </label>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th
                                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Student Name</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Course</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Grade</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Date</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            John Doe</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            Introduction to Computer Science</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            A</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            2023-05-12</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-4">
                                                <button
                                                    class="text-gray-500 hover:text-primary transition-colors"
                                                    title="Edit">
                                                    <span class="material-symbols-outlined text-xl">edit</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-red-500 transition-colors"
                                                    title="Delete">
                                                    <span class="material-symbols-outlined text-xl">delete</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-blue-500 transition-colors"
                                                    title="View Details">
                                                    <span class="material-symbols-outlined text-xl">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Jane Smith</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            Calculus I</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            B+</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            2023-05-15</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-4">
                                                <button
                                                    class="text-gray-500 hover:text-primary transition-colors"
                                                    title="Edit">
                                                    <span class="material-symbols-outlined text-xl">edit</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-red-500 transition-colors"
                                                    title="Delete">
                                                    <span class="material-symbols-outlined text-xl">delete</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-blue-500 transition-colors"
                                                    title="View Details">
                                                    <span class="material-symbols-outlined text-xl">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Peter Jones</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            Physics for Engineers</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            A-</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            2023-05-18</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-4">
                                                <button
                                                    class="text-gray-500 hover:text-primary transition-colors"
                                                    title="Edit">
                                                    <span class="material-symbols-outlined text-xl">edit</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-red-500 transition-colors"
                                                    title="Delete">
                                                    <span class="material-symbols-outlined text-xl">delete</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-blue-500 transition-colors"
                                                    title="View Details">
                                                    <span class="material-symbols-outlined text-xl">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Mary Johnson</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            English Literature</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            B</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            2023-05-20</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-4">
                                                <button
                                                    class="text-gray-500 hover:text-primary transition-colors"
                                                    title="Edit">
                                                    <span class="material-symbols-outlined text-xl">edit</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-red-500 transition-colors"
                                                    title="Delete">
                                                    <span class="material-symbols-outlined text-xl">delete</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-blue-500 transition-colors"
                                                    title="View Details">
                                                    <span class="material-symbols-outlined text-xl">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            David Williams</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            Art History</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            C+</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            2023-05-22</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-4">
                                                <button
                                                    class="text-gray-500 hover:text-primary transition-colors"
                                                    title="Edit">
                                                    <span class="material-symbols-outlined text-xl">edit</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-red-500 transition-colors"
                                                    title="Delete">
                                                    <span class="material-symbols-outlined text-xl">delete</span>
                                                </button>
                                                <button
                                                    class="text-gray-500 hover:text-blue-500 transition-colors"
                                                    title="View Details">
                                                    <span class="material-symbols-outlined text-xl">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="flex items-center justify-between mt-4">
                            <p class="text-sm text-gray-500">Showing 1-5 of 100 entries</p>
                            <div class="flex items-center justify-center">
                                <a class="flex size-10 items-center justify-center text-gray-500 hover:text-primary transition-colors"
                                    href="#">
                                    <span class="material-symbols-outlined text-lg">chevron_left</span>
                                </a>
                                <a class="text-sm font-bold leading-normal flex size-10 items-center justify-center text-white bg-primary rounded-full"
                                    href="#">1</a>
                                <a class="text-sm font-normal leading-normal flex size-10 items-center justify-center text-gray-500 hover:text-primary rounded-full"
                                    href="#">2</a>
                                <a class="text-sm font-normal leading-normal flex size-10 items-center justify-center text-gray-500 hover:text-primary rounded-full"
                                    href="#">3</a>
                                <span
                                    class="text-sm font-normal leading-normal flex size-10 items-center justify-center text-gray-500"
                                    href="#">...</span>
                                <a class="text-sm font-normal leading-normal flex size-10 items-center justify-center text-gray-500 hover:text-primary rounded-full"
                                    href="#">20</a>
                                <a class="flex size-10 items-center justify-center text-gray-500 hover:text-primary transition-colors"
                                    href="#">
                                    <span class="material-symbols-outlined text-lg">chevron_right</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>

</html>
