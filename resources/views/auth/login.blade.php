<x-layouts.guest title="Login">

    <div class="card bg-base-100 shadow-2xl rounded-2xl w-full max-w-[420px]">
        <div class="card-body my-2 p-[40px]">

            {{-- Logo & Title --}}
            <div class="text-center mb-8">
                <img src="{{ asset('images/logo-bengkot.png') }}"
                    class="w-[60px] h-[60px] rounded-[16px] object-cover mx-auto mb-[14px] block">

                <h1 class="text-[1.5rem] font-extrabold text-[#1e2d6b] m-0 mb-[6px]">
                    Poliklinik
                </h1>

                <p class="text-[0.83rem] text-slate-400 m-0">
                    Masuk ke akun Anda
                </p>
            </div>

            @if (session('success'))
            <div class="alert alert-success mb-5 rounded-xl text-[0.83rem]">
                <i class="fas fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            {{-- Error Alert --}}
            @if (session('throttle_seconds'))
            <div id="throttle_alert" class="alert alert-error mb-5 rounded-xl text-[0.83rem]">
                <i class="fas fa-circle-xmark"></i>
                <span>
                    Terlalu banyak percobaan login. Silakan coba lagi dalam
                    <strong id="throttle_countdown">{{ (int) session('throttle_seconds') }}</strong> detik.
                </span>
            </div>
            @elseif (isset($errors) && $errors->any())
            <div class="alert alert-error mb-5 rounded-xl text-[0.83rem]">
                <i class="fas fa-circle-xmark"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif


            <form action="{{ route('login') }}" method="POST">
                @csrf


                {{-- Email --}}
                <div class="form-control mb-4">

                    <label class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">
                            Email
                        </span>
                    </label>

                    <label class="input input-bordered flex items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-envelope text-slate-400 text-[0.82rem]"></i>

                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email..."
                            class="grow bg-transparent text-slate-800 text-[0.88rem]" required>
                    </label>

                </div>


                {{-- Password --}}
                <div class="form-control mb-6">

                    <label class="label pb-1">
                        <span class="text-[0.82rem] font-semibold text-gray-700">
                            Password
                        </span>
                    </label>

                    <label class="input input-bordered flex items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50">
                        <i class="fas fa-lock text-slate-400 text-[0.82rem]"></i>

                        <input type="password" name="password" id="password_login" placeholder="Masukkan password..."
                            class="grow bg-transparent text-slate-800 text-[0.88rem]" required>

                        <i class="fas fa-eye text-slate-400 text-[0.82rem] cursor-pointer" id="toggle_login"
                            onclick="togglePassword('password_login', 'toggle_login')"></i>

                    </label>

                </div>


                {{-- Submit Button --}}
                <button type="submit" id="login_submit_btn"
                    class="btn-primary-gradient mt-6 disabled:opacity-60 disabled:cursor-not-allowed"
                    {{ session('throttle_seconds') ? 'disabled' : '' }}>
                    <i class="fas fa-right-to-bracket"></i>
                    Login
                </button>

            </form>


            {{-- Register --}}
            <p class="text-center mt-5 text-[0.83rem] text-slate-400">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#2d4499] font-bold no-underline">
                    Register
                </a>
            </p>

        </div>
    </div>


    @push('scripts')
    <script>
        function togglePassword(inputId, iconId) {

            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } 
            else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }

        }

    </script>

    @if (session('throttle_seconds'))
    <script>
        (function () {
            let remaining = {{ (int) session('throttle_seconds') }};
            const countdownEl = document.getElementById('throttle_countdown');
            const alertEl = document.getElementById('throttle_alert');
            const submitBtn = document.getElementById('login_submit_btn');

            if (!countdownEl || remaining <= 0) {
                if (submitBtn) submitBtn.disabled = false;
                return;
            }

            const timer = setInterval(function () {
                remaining -= 1;

                if (remaining <= 0) {
                    clearInterval(timer);
                    if (alertEl) alertEl.remove();
                    if (submitBtn) submitBtn.disabled = false;
                    return;
                }

                countdownEl.textContent = remaining;
            }, 1000);
        })();
    </script>
    @endif
    @endpush

</x-layouts.guest>