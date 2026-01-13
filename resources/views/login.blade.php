<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>University Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&amp;display=swap"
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
    <style>
        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24
        }
    </style>
</head>

<body class="bg-background-light font-display">
    <div class="relative flex min-h-screen w-full flex-col items-center justify-center bg-white group/design-root"
        style='font-family: Inter, "Noto Sans", sans-serif;'>
        <div class="flex w-full max-w-md flex-col items-center gap-8 p-8">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10">
                    <svg class="h-6 w-6 text-primary" fill="currentColor" viewbox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 2L1 9l4 2.18v6.32l7 3.5 7-3.5V11.18L23 9 12 2zm0 2.31L19.59 8 12 11.69 4.41 8 12 4.31zM6 12.23l6 3 6-3v4.09l-6 3-6-3v-4.09z">
                        </path>
                    </svg>
                </div>
                <p class="text-2xl font-semibold text-[#111418]">University Portal</p>
            </div>
            <div class="w-full rounded-xl bg-white p-8 shadow-lg">
                <div class="flex flex-col gap-6">
                    <div class="text-center">
                        <p class="text-3xl font-black text-[#111418] tracking-tight">Welcome</p>
                        <p class="mt-2 text-base text-[#60758a]">Sign in to your account</p>
                    </div>
                    <div class="flex flex-col gap-4">
                        <label class="flex flex-col">
                            <p class="text-base font-medium text-[#111418] pb-2">Username or Email</p>
                            <input
                                class="form-input flex w-full resize-none overflow-hidden rounded-lg border border-[#dbe0e6] bg-white p-3.5 text-base text-[#111418] placeholder:text-[#60758a] focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                placeholder="Enter your username or email" value="" />
                        </label>
                        <label class="flex flex-col">
                            <p class="text-base font-medium text-[#111418] pb-2">Password</p>
                            <div class="relative flex w-full items-stretch">
                                <input
                                    class="form-input flex w-full flex-1 resize-none overflow-hidden rounded-lg border border-[#dbe0e6] bg-white p-3.5 pr-10 text-base text-[#111418] placeholder:text-[#60758a] focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                    placeholder="Enter your password" type="password" value="" />
                                <button
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#60758a] hover:text-primary">
                                    <span class="material-symbols-outlined">visibility_off</span>
                                </button>
                            </div>
                        </label>
                        <p class="text-sm font-normal text-primary underline self-end cursor-pointer">Forgot Password?
                        </p>
                    </div>
                    <button
                        class="flex items-center justify-center rounded-lg bg-primary p-4 text-base font-medium text-white shadow-md transition-all hover:bg-primary/90 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">Login</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
