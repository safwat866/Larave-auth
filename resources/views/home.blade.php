@extends("index")

@push("styles")
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@section("content")

    <nav class="bg-white shadow flex justify-end items-center gap-5 py-4 dark:bg-gray-800">

        <div class=" flex justify-end text-2xl cursor-pointer dark:text-white">
            <i class="" id="theme"></i>
        </div>

        <form action="{{route("logout")}}" method="POST" class="mr-28">
            @csrf
            <button
                class="text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">Logout</button>
        </form>
    </nav>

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

    <div
        class="w-full max-w-sm m-auto mt-10 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
        <div class="flex flex-col items-center p-8">
            @if (auth()->user()->avatar)
                <img class="w-24 h-24 mb-3 rounded-full shadow-lg" src="{{auth()->user()->avatar}}" alt="Bonnie image" />
            @else
                <img src="https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png"
                    class="w-24 h-24 mb-3 rounded-full shadow-lg" alt="">
            @endif

            <div>
                <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white text-left">username:
                    {{auth()->user()->name}}
                </h5>

                @if (auth()->user()->email)
                    <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white text-left">email:
                        {{auth()->user()->email}}
                    </h5>
                @endif

                <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white text-left">
                    login method:

                    @if (auth()->user()->google_id)
                        Google
                    @elseif (auth()->user()->github_id)
                        Github
                    @else
                        Normal Login
                    @endif


                </h5>
            </div>

        </div>
    </div>


@endsection