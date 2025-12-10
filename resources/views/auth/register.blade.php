<x-auth>
     <div id="toast" class="toast">
        <i class="fas fa-exclamation-triangle blink" style="margin-right: 8px;"></i>
        <span id="toastMessage"></span>
    </div>

<div class="form-container ">
   <form method="POST" action="{{ route('register') }}">
    @csrf
    <div style="text-align: center;">
         <a href="{{url('/')}}"><img src="{{ asset('images/log.png') }}" style="height:120px; width:160px; margin-top:-30px;"></a>
    </div>

    <div class="form-group">
        <i class="fas fa-user"></i>
        <input type="text" name="name" class="form-control" placeholder="Username" required>
    </div>

    <div class="form-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
    </div>

    <div class="form-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" class="form-control" placeholder="Create Password" id="registerPassword" required>
        <span class="password-toggle" ></span>
    </div>

    <div class="form-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" id="confirmPassword" required>
        <span class="password-toggle" ></span>
    </div>

    <div class="terms" style="margin-left:25px;">
        <input type="checkbox" id="terms" required>
        <label for="terms">I agree to the 
            <a href="#" onclick="alert('This feature has not been implemented yet. We apologize.')">Terms and conditions</a>
        </label>
    </div>

    <button type="submit" class="btn">
        <i class="fas fa-user-shield"></i> Register
    </button>


    <p class="toggle-text">
        Already have access?
        <a class="toggle-link" href="{{ route('show.login') }}">Login</a>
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


