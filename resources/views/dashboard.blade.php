@extends('layouts.sidebar')
@section('content')
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
                <p class="text-gray-500 dark:text-gray-400">Bienvenue , {{ Auth::user() ->name}}!</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-72">
                    <label class="flex flex-col h-12 w-full">
                        <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                            <div
                                class="text-gray-500 dark:text-gray-400 flex bg-white dark:bg-gray-800 items-center justify-center pl-4 rounded-l-lg border border-gray-200 dark:border-gray-700 border-r-0">
                                <span class="material-symbols-outlined">search</span>
                            </div>
                            <input
                                class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 h-full placeholder:text-gray-500 dark:placeholder:text-gray-400 px-4 rounded-l-none border-l-0 text-base font-normal"
                                placeholder="Rechercher..." value="" />
                        </div>
                    </label>
                </div>
                <button
                    class="p-3 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-12"
                    data-alt="User profile picture"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC-CpqLii7PePoH3cxj99fzQnHKv6D46Xm13IPod2saUtHCv5I_QQ_d4zY_WfDgLR5ca0vpJ4azjheiJncG1bZh8sQ-l3fXpwXwRP2yHk9t2QX289tIfqJZamE_hqrUkUk5Y8d9a2bH5tENU_oUeMR3sCpunfFd8EaJTeCwVMfjQ6sgpgIRoCmbvc6IqO0pzp4HOlVuF54a5McvZ6vpXB5DwVhT90XWevDIWsqAwNoHT92jtKm_rlGJnPtTYgac2QMx6y2LwI0Zrbg");'>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div
                class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-800 shadow-md border border-gray-200 dark:border-gray-700">
                <p class="text-gray-600 dark:text-gray-300 text-base font-medium">Total Etudiants</p>
                <p class="text-gray-900 dark:text-white tracking-tight text-4xl font-bold">12,345</p>
                <p class="text-green-500 text-base font-medium">+5% this month</p>
            </div>
            <div
                class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-800 shadow-md border border-gray-200 dark:border-gray-700">
                <p class="text-gray-600 dark:text-gray-300 text-base font-medium">Cours actifs</p>
                <p class="text-gray-900 dark:text-white tracking-tight text-4xl font-bold">567</p>
                <p class="text-green-500 text-base font-medium">+2% this semester</p>
            </div>
            <div
                class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-800 shadow-md border border-gray-200 dark:border-gray-700">
                <p class="text-gray-600 dark:text-gray-300 text-base font-medium">Total Proffesseur</p>
                <p class="text-gray-900 dark:text-white tracking-tight text-4xl font-bold">890</p>
                <p class="text-green-500 text-base font-medium">+1% this year</p>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-gradient-to-br from-blue-400 to-primary text-white shadow-lg">
                <p class="text-blue-100 text-base font-medium">Nouvelles Notifications</p>
                <p class="text-white tracking-tight text-4xl font-bold">12</p>
                <p class="text-blue-200 text-base font-medium">3 urgent</p>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-6">
            <div
                class="col-span-2 flex flex-col gap-4 p-6 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-md">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-900 dark:text-white text-lg font-bold">Student Enrollment Over Time</p>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Last 6 Months</p>
                    </div>
                    <div class="flex items-center gap-1">
                        <p class="text-green-500 text-base font-semibold">+5%</p>
                    </div>
                </div>
                <div
                    class="grid min-h-[280px] grid-flow-col gap-6 grid-rows-[1fr_auto] items-end justify-items-center px-3 pt-4">
                    <div class="bg-primary/20 dark:bg-primary/30 w-full rounded-t-lg" style="height: 60%;"></div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Jan</p>
                    <div class="bg-primary/20 dark:bg-primary/30 w-full rounded-t-lg" style="height: 40%;"></div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Feb</p>
                    <div class="bg-primary w-full rounded-t-lg" style="height: 80%;"></div>
                    <p class="text-gray-900 dark:text-white text-sm font-bold">Mar</p>
                    <div class="bg-primary/20 dark:bg-primary/30 w-full rounded-t-lg" style="height: 10%;"></div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Apr</p>
                    <div class="bg-primary/20 dark:bg-primary/30 w-full rounded-t-lg" style="height: 20%;"></div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">May</p>
                    <div class="bg-primary w-full rounded-t-lg" style="height: 85%;"></div>
                    <p class="text-gray-900 dark:text-white text-sm font-bold">Jun</p>
                </div>
            </div>
            <div
                class="col-span-1 flex flex-col gap-4 p-6 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-md">
                <h2 class="text-gray-900 dark:text-white text-lg font-bold">Recent Notifications</h2>
                <div class="flex flex-col gap-4">
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-blue-100 dark:bg-blue-900/50 rounded-full">
                            <span class="material-symbols-outlined text-primary dark:text-blue-300">school</span>
                        </div>
                        <div>
                            <p class="text-gray-800 dark:text-gray-200 font-semibold">New Course Enrollment</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">John Doe enrolled in "CS101".</p>
                            <p class="text-gray-400 dark:text-gray-500 text-xs mt-1">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-green-100 dark:bg-green-900/50 rounded-full">
                            <span class="material-symbols-outlined text-green-600 dark:text-green-300">grade</span>
                        </div>
                        <div>
                            <p class="text-gray-800 dark:text-gray-200 font-semibold">Grades Submitted</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Prof. Smith submitted final grades.</p>
                            <p class="text-gray-400 dark:text-gray-500 text-xs mt-1">1 day ago</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-yellow-100 dark:bg-yellow-900/50 rounded-full">
                            <span
                                class="material-symbols-outlined text-yellow-600 dark:text-yellow-300">event_upcoming</span>
                        </div>
                        <div>
                            <p class="text-gray-800 dark:text-gray-200 font-semibold">Upcoming Deadline</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Project proposals are due tomorrow.</p>
                            <p class="text-gray-400 dark:text-gray-500 text-xs mt-1">2 days ago</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-red-100 dark:bg-red-900/50 rounded-full">
                            <span class="material-symbols-outlined text-red-600 dark:text-red-300">campaign</span>
                        </div>
                        <div>
                            <p class="text-gray-800 dark:text-gray-200 font-semibold">Campus Announcement</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Library will be closed on Friday.</p>
                            <p class="text-gray-400 dark:text-gray-500 text-xs mt-1">3 days ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
