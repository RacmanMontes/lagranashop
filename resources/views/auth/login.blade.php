<x-auth>
   
    <div id="toast" class="toast">
        <i class="fas fa-exclamation-triangle blink" style="margin-right: 8px;"></i>
        <span id="toastMessage"></span>
    </div>

    <div class="form-container login-container">
        <form method="POST" action="{{ route('login') }}" autocomplete="off">
            @csrf

            
            <div style="text-align: center;">
               <a href="{{url('/')}}"> <img src="{{ asset('images/log.png') }}" style="height:120px; width:160px; margin-top:-30px;"></a>
            </div>

           
            <div class="system-alert">
                <i class="fas fa-shield-alt blink"></i>
                <span>Secure authentication required</span>
            </div>

           
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" autocomplete="off" name="name" class="form-control" placeholder="Username" required>
            </div>

            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" autocomplete="off" name="password" class="form-control" placeholder="Password" id="loginPassword" required>
                <span class="password-toggle" onclick="togglePassword('loginPassword', this)">
                    
                </span>
            </div>

           
            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox"> Remember credentials
                </label>
                <a href="#" class="forgot-password" onclick="alert('It has not been implemented yet. Sorry.')">Access recovery</a>
            </div>

            <!-- Submit button -->
            <button type="submit" class="btn">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>

            

            

            
            <p class="toggle-text">
                New to system? 
                <a class="toggle-link" href="{{ route('show.register') }}">Register</a>
            </p>
        </form>
    </div>

   
<script>
    function showToast(message) {
        const toast = document.getElementById("toast");
        const toastMessage = document.getElementById("toastMessage");
        toastMessage.textContent = message;
        toast.classList.add("show");

        toast.style.transform = "translateY(0)";
        toast.style.opacity = "1";

        setTimeout(() => {
            toast.classList.remove("show");
            toast.style.transform = "translateY(-20px)";
            toast.style.opacity = "0";
        }, 3000);
    }

</script>


@if($errors->any())
    <script>
        @foreach($errors->all() as $error)
            showToast("{{ $error }}");
        @endforeach
    </script>
@endif

@if(session('login_error'))
    <script>
        showToast("{{ session('login_error') }}");
    </script>
@endif

</x-auth>

<style>
    
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #f44336;
        color: white;
        padding: 12px 20px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
        opacity: 0;
        transform: translateY(-20px);
        transition: all 0.3s ease;
        z-index: 9999;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>
