<x-layout>
     <div class="topbar">
        <div class="logo">
            <i class="fas fa-history"></i>
            <span>Logs</span>
        </div>
        <div class="user-info">
            <span>Hi there, {{ auth()->user()->name ?? 'Guest' }}</span>
        </div>
    </div>

    <div class="tb-content" style="padding: 2rem;">

        
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem;">
            <input 
                type="text" 
                id="searchInput" 
                placeholder="Search by part or buyer..." 
                value="{{ request('search') }}"
                style="padding: 0.4rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);"
            >

            <input 
                type="date" 
                id="fromDate" 
                value="{{ request('from') }}"
                style="padding: 0.4rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon); display:none;"
            >

            <input 
                type="date" 
                id="toDate" 
                value="{{ request('to') }}"
                style="padding: 0.4rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);  display:none;"
            >

            <button 
                id="searchBtn" 
                class="btn-sm" 
                style="background: var(--accent-neon); color: var(--primary); padding: 0.4rem 1rem; border-radius: 6px;">
                Search
            </button>
        </div>

        
        <table class="custom-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: var(--secondary); color: var(--accent-neon);">
                    <th>Part Name</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Buyer Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Quantity Dispensed</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr style="background-color: var(--card-bg); border-bottom: 1px solid var(--accent-neon); text-align: center;">
                        <td>{{ $log->part->name }}</td>
                        <td>{{ $log->part->brand }}</td>
                        <td>{{ $log->part->model }}</td>
                        <td>{{ $log->buyer_name }}</td>
                        <td>{{ $log->contact }}</td>
                        <td>{{ $log->address }}</td>
                        <td>{{ $log->quantity }}</td>
                        <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="color: var(--accent-neon); text-align: center;">No logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        
        <div class="pagination-wrapper" style="margin-top: 1rem;">
            @if ($logs->lastPage() > 1)
                <ul class="custom-pagination">
                    @for ($i = 1; $i <= $logs->lastPage(); $i++)
                        <li class="{{ $logs->currentPage() == $i ? 'active' : '' }}">
                            <a href="{{ $logs->url($i) }}">{{ $i }}</a>
                        </li>
                    @endfor
                </ul>
            @endif
        </div>
    </div>

 <script>
    const searchInput = document.getElementById('searchInput');
    const fromDate = document.getElementById('fromDate');
    const toDate = document.getElementById('toDate');
    const searchBtn = document.getElementById('searchBtn');

    const buildUrl = () => {
        let query = searchInput.value.trim();
        let from = fromDate.value;
        let to = toDate.value;

        let url = "{{ route('dispense.logs') }}";
        let params = [];

        if(query) params.push("search=" + encodeURIComponent(query));
        if(from) params.push("from=" + from);
        if(to) params.push("to=" + to);

        if(params.length) url += "?" + params.join("&");
        return url;
    }

    // Search button click
    searchBtn.addEventListener('click', () => {
        window.location.href = buildUrl();
    });

    // Enter key triggers search
    searchInput.addEventListener('keypress', (e) => {
        if(e.key === 'Enter') searchBtn.click();
    });

    // Auto refresh when input is cleared
    searchInput.addEventListener('input', () => {
        if(searchInput.value.trim() === "") {
            window.location.href = "{{ route('dispense.logs') }}";
        }
    });
</script>


    <style>
        .custom-table th, 
        .custom-table td {
            padding: 0.8rem;
            border-bottom: 1px solid var(--accent-neon);
        }

        .custom-table th {
            border-bottom: 2px solid var(--accent-neon);
        }

        .custom-table td:last-child {
            border-right: none;
        }
    </style>
</x-layout>
