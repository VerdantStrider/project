@vite(['resources/css/app.css', 'resources/js/app.js'])
<div class="justify-center px-5  items-center overflow-y-auto h-screen bg-gray-700">
    <div
        class="shadow-black shadow-lg  mx-auto bg-white rounded h-98 w-full max-w-xs sm:max-w-sm md:max-w-md lg:max-w-lg px-5 sm:px-0">
        <img src="{{ asset('image/logo-min.jpg') }}" alt="Logo" class="mx-auto size-[100px] mt-4 mb-2">
        <h1 class="text-2xl sm:text-3xl text-center font-semibold py-3 text-blue-500"> Daftar dlu eak!</h1>
        <p class="text-sm sm:text-base text-blue-500 text-center pb-3"><i class="fa-solid fa-user text-blue-700"></i>
            Daftar disini!
        </p>
        <hr class="mt-1">
        @if ($errors->any())
            <div class="bg-red-500 text-white font-semibold rounded shadow-black shadow-2xl p-3 mt-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="m-3 p-2">
                {{-- Username dengan icon --}}
                <label for="name" class="flex font-semibold text-sm sm:text-base mb-2 text-blue-500"> Username
                </label>
                <div class="relative">
                    <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-600"></i>
                    <input type="text" name="name"
                        class="bg-white border-2 border-blue-500 shadow-xl w-full text-sm sm:text-base pl-10 pr-4 py-2 rounded focus:outline-1 focus:outline-offset-2 focus:outline-gray-800"
                        id="nama" placeholder="Masukan Username..." required>
                </div>

                {{-- Email --}}
                <div class="py-2">
                    <label for="email" class="flex font-semibold text-sm sm:text-base mb-2 text-blue-500"> Email
                    </label>
                    <div class="relative">
                        <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-600"></i>
                        <input type="email" name="email"
                            class="bg-white border-2 border-blue-500 shadow-xl w-full text-sm sm:text-base pl-10 pr-4 py-2 rounded focus:outline-1 focus:outline-offset-2 focus:outline-gray-800"
                            id="email" placeholder="Masukan Username..." required>
                    </div>
                </div>

                <!-- Password Field dengan Alpine.js -->
                <div class="mb-4" x-data="{ showPassword: false }">
                    <label class="block text-blue-600 font-semibold mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input :type="showPassword ? 'text' : 'password'" name="password"
                            placeholder="Masukan Password..."
                            class="w-full pl-10 pr-12 py-2 border-2 border-blue-500 rounded focus:outline-none focus:border-blue-600">

                        <!-- Toggle Button -->
                        <button type="button" @click="showPassword = !showPassword"
                            class="absolute right-3 top-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                            <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password Field dengan Alpine.js -->
                <div class="mb-4" x-data="{ showConfirmPassword: false }">
                    <label class="block text-blue-600 font-semibold mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation"
                            placeholder="Konfirmasi Password..."
                            class="w-full pl-10 pr-12 py-2 border-2 border-blue-500 rounded focus:outline-none focus:border-blue-600">

                        <!-- Toggle Button -->
                        <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute right-3 top-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                            <i :class="showConfirmPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="py-2">
                    <div class="flex justify-between items-center text-sm">
                        <a href="{{ route('login') }}" class="text-blue-400 hover:underline hover:text-blue-500"> Sudah
                            Punya Akun? </a></p>
                    </div>
                </div>
                <div
                    class="bg-gray-400 text-center rounded shadow-black shadow-2xl py-2 mt-5 cursor-pointer hover:bg-gray-300 transition">
                    <button type="submit"
                        class="w-full focus:outline-1 focus:outline-offset-2 focus:outline-gray-800"><i
                            class="fa-solid fa-right-to-bracket"></i>
                        DAFTAR
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
