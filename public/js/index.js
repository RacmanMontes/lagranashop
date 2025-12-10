 
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');

// Search button
searchBtn.addEventListener('click', function () {
    let query = searchInput.value.trim();
    window.location.href = "{{ route('parts.index') }}" + "?search=" + encodeURIComponent(query);
});

// Auto refresh when input is cleared
searchInput.addEventListener('input', function () {
    if (this.value.trim() === "") {
        window.location.href = "{{ route('parts.index') }}";
    }
});

document.addEventListener("DOMContentLoaded", function() {
    const toast = document.getElementById('toast');
    const message = document.getElementById('toast-message');

    @if(session('success_add'))
        message.textContent = "{{ session('success_add') }}";
        toast.style.display = 'block';
        toast.classList.add('show');
    @elseif(session('success_update'))
        message.textContent = "{{ session('success_update') }}";
        toast.style.display = 'block';
        toast.classList.add('show');
    @elseif(session('success_dispense'))
        message.textContent = "{{ session('success_dispense') }}";
        toast.style.display = 'block';
        toast.classList.add('show');
    @endif

    if (toast.classList.contains('show')) {
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.style.display = 'none', 500); // hide after fade
        }, 3000);
    }
});


