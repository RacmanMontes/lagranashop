<x-layout>


<div id="toast" class="toast" style="display: none;">
    <span id="toast-message"></span>
</div>


    <div class="topbar">
        <div class="logo">
            <i class="fas fa-puzzle-piece"></i>
            <span>Parts</span>
        </div>

        <div class="user-info">
            <span>Hi there, {{ auth()->user()->name ?? 'Guest' }}</span>
        </div>
    </div>

    
    <div class="tb-content" style="padding: 2rem; ">

        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; gap: 1rem; flex-wrap: wrap; margin-top:-0.5rem;">

           
          <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <input 
                type="text" 
                id="searchInput"
                placeholder="Search parts..." 
                value="{{ request('search') }}"
                style="padding: 0.4rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);"
            >

            <button 
                id="searchBtn"
                class="btn-sm"
                style="background: var(--accent-neon); color: var(--primary); padding: 0.4rem 1rem; border-radius: 6px;"
            >
                Search
            </button>
           </div>


           
            <a href="{{ route('parts.create') }}" 
                class="btn"
                style="background: linear-gradient(45deg, var(--accent-neon), var(--accent-green)); 
                       color: var(--primary); padding: 0.4rem 1.2rem; border-radius: 8px; text-decoration: none; box-shadow: 0 0 10px var(--accent-neon);">
                Add New
            </a>
        </div>

        @if(session('success'))
            <div class="alert" style="background-color: var(--accent-green); color: var(--primary); padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem;">
                {{ session('success') }}
            </div>
        @endif

        <table class="custom-table" style="width: 100%; border-collapse: collapse; ">
            <thead>
                <tr style="background-color: var(--secondary); color: var(--accent-neon); text-shadow: 0 0 5px var(--accent-neon);">
                    <th style="padding: 0.8rem;">Id</th>
                    <th style="padding: 0.8rem;">Name</th>
                    <th style="padding: 0.8rem;">Brand</th>
                    <th style="padding: 0.8rem;">Model</th>
                    <th style="padding: 0.8rem;">Quantity</th>
                    <th style="padding: 0.8rem;">Price</th>
                    <th style="padding: 0.8rem;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($parts as $p)
                    <tr 
                        class="{{ $p->quantity <= $p->reorder_level ? 'low-stock' : '' }}">
                        <td style="padding: 0.5rem;">{{ $p->id }}</td>
                        <td style="padding: 0.5rem;">{{ $p->name }}</td>
                        <td style="padding: 0.5rem;">{{ $p->brand }}</td>
                        <td style="padding: 0.5rem;">{{ $p->model }}</td>
                        <td style="padding: 0.5rem;">{{ $p->quantity }}</td>
                       
                        <td style="padding: 0.5rem;">{{ $p->price }}</td>
                        <td style="padding: 0.5rem; display: flex; gap: 0.3rem; justify-content: center;">

                            
                            <a href="{{ route('parts.show', $p->id) }}" 
                                class="btn-sm" 
                                style="background-color: var(--accent-neon); color: var(--primary); border-radius: 6px; text-decoration: none; padding: 0.4rem ;" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>

                           
                            <a href="{{ route('parts.edit', $p->id) }}" 
                                class="btn-sm" 
                                style="background-color: var(--accent-neon); color: var(--primary); border-radius: 6px; text-decoration: none; padding: 0.4rem;" title="Edit Part">
                                <i class="fas fa-edit"></i>
                            </a>

                            
                            <a href="{{ route('parts.increase', $p->id) }}" 
                                class="btn-sm" 
                                style="background-color: var(--accent-neon); color: var(--primary); border-radius: 6px; text-decoration: none; padding: 0.4rem;"    title="Increase Stock">
                                <i class="fas fa-plus"></i>
                            </a>

                            
                            <a href="{{ route('parts.dispense', $p->id) }}" 
                                class="btn-sm" 
                                style="background-color: var(--accent-neon); color: var(--primary); border-radius: 6px; text-decoration: none; padding: 0.4rem;"   title="Dispense Stock">
                                <i class="fas fa-minus"></i>
                            </a>

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 1rem; color: var(--accent-neon); text-align: center;">
                            No parts found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
     <div class="pagination-wrapper" style="margin-top: 1rem;">
    @if ($parts->lastPage() > 1)
        <ul class="custom-pagination">
            @for ($i = 1; $i <= $parts->lastPage(); $i++)
                <li class="{{ $parts->currentPage() == $i ? 'active' : '' }}">
                    <a href="{{ $parts->url($i) }}">{{ $i }}</a>
                </li>
            @endfor
        </ul>
    @endif
</div>


    </div>

        <script>
        const searchInput = document.getElementById('searchInput');
        const searchBtn = document.getElementById('searchBtn');


        searchBtn.addEventListener('click', function () {
            let query = searchInput.value.trim();
            window.location.href = "{{ route('parts.index') }}" + "?search=" + encodeURIComponent(query);
        });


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


        </script>



   
</x-layout>
