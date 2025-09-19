@extends("index")

@push("styles")
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@section("content")
    <div class="px-2">
        <form class="max-w-sm mx-auto" method="POST" action="{{route("login")}}">
            @csrf

            <div class="my-10 flex justify-end text-2xl cursor-pointer dark:text-white">
                <i class="" id="theme"></i>
            </div>

            @push("scripts")
                <script>
                    const toggleTheme = document.getElementById("theme");
                    toggleTheme.className = localStorage.getItem("theme") == "dark" ? "fa-solid fa-sun" : "fa-solid fa-moon";

                    toggleTheme.onclick = function () {
                        document.documentElement.classList.toggle("dark");
                        localStorage.setItem("theme", document.documentElement.className);
                        toggleTheme.className = localStorage.getItem("theme") == "dark" ? "fa-solid fa-sun" : "fa-solid fa-moon"
                    }
                </script>
            @endpush

            <div class="mb-5">
                <h1 class="text-3xl dark:text-white">Login</h1>
            </div>
            <div class="mb-5">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your email</label>
                <input type="email" id="email"
                    class="bg-gray-50 @error("email") !border-red-600 @enderror border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="user@example.com" name="email" value="{{old('email')}}" />
                @error("email")
                    <span class="text-red-600"> {{$message}} </span>
                @enderror
            </div>
            <div class="mb-5">
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your
                    password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" autocomplete="new-password" placeholder="password"
                        class="bg-gray-50 border @error("password") !border-red-600 @enderror border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" />
                    <div class="absolute top-[50%] right-5 translate-y-[-50%] cursor-pointer dark:text-white">
                        <i class="fa-solid fa-eye" id="show-password"></i>
                    </div>
                </div>

                @error("password")
                    <span class="text-red-600"> {{$message}}</span>
                @enderror

                @push("scripts")
                    <script>
                        const showPassword = document.getElementById("show-password");
                        const passwordInput = document.getElementById("password");
                        showPassword.onclick = function () {
                            if (passwordInput.type == 'password') {
                                passwordInput.setAttribute("type", "text");
                                showPassword.className = "fa-solid fa-eye-slash"
                            } else {
                                passwordInput.setAttribute("type", "password");
                                showPassword.className = "fa-solid fa-eye"
                            }
                        }
                    </script>
                @endpush

            </div>

            <button type="submit"
                class="mb-5 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>

            <div class="mb-8">
                <p class="w-full text-center text-xl separator relative">
                    <span
                        class="bg-white relative z-10 p-3 dark:bg-[#111827] dark:text-white transition-colors duration-200">or</span>
                </p>
            </div>
        </form>

        <div class="max-w-sm mx-auto">
            <div class="mb-3">
                <a href="{{url("/auth/google")}}" id="google"
                    class="max-h-[48px] dark:bg-white dark:border-gray-800 dark:hover:bg-gray-400 flex items-center justify-center gap-2 border border-gray-300  hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg w-full sm:w-auto px-5 py-2.5 text-center">
                    @csrf
                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="30" height="30" viewBox="0 0 48 48">
                        <path fill="#FFC107"
                            d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z">
                        </path>
                        <path fill="#FF3D00"
                            d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z">
                        </path>
                        <path fill="#4CAF50"
                            d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z">
                        </path>
                        <path fill="#1976D2"
                            d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z">
                        </path>
                    </svg>
                    Login with Google
                </a>
            </div>

            <div class="mb-3">
                <a href="{{url("/auth/facebook")}}" id="facebook"
                    class="flex justify-center items-center gap-2 text-white bg-[#0966ff] hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    @csrf
                    <img width="30" height="30" src="https://img.icons8.com/fluency/48/facebook-new.png"
                        alt="facebook-new" />
                    Login with Facebook
                </a>
            </div>

            <div class="mb-3">
                <a href="{{url('/auth/github')}}" id="github"
                    class="flex justify-center items-center gap-2 text-white bg-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg w-full sm:w-auto px-5 py-3 text-center dark:hover:bg-gray-700">
                    @csrf
                    <i class="fa-brands fa-github text-2xl"></i>
                    Login with Github
                </a>
            </div>
        </div>
    </div>
@endsection