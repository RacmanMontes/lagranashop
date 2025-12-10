<x-layout>
    <div class="topbar">
        <div class="logo">
            <i class="fas fa-puzzle-piece"></i>
            <span>Parts</span>
        </div>
        <div class="user-info">
            <span>Hi there, {{ auth()->user()->name ?? 'Guest' }}</span>
        </div>
    </div>

    <div class="tb-content" style="padding: 2rem; max-width: 600px; margin: auto;">
        <fieldset style="border: 1px solid var(--accent-neon); border-radius: 12px; padding: 1.5rem; background: var(--card-bg); box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
            <legend style="color: var(--accent-neon); font-size: 2rem; font-weight:bold; text-align:center; margin-left: auto; margin-right: auto; padding: 0 10px;">Part Details</legend>
                <div style="display: flex; flex-direction: column; gap: 0.8rem; margin-top: 1rem;">
                    
                    <div style="display: flex; justify-content: space-between;">
                        <strong style="color: var(--accent-neon);">Part Name:</strong>
                        <span>{{ $part->name }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between;">
                        <strong style="color: var(--accent-neon);">Brand:</strong>
                        <span>{{ $part->brand }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between;">
                        <strong style="color: var(--accent-neon);">Stock Quantity:</strong>
                        <span>{{ $part->quantity }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between;">
                        <strong style="color: var(--accent-neon);">Price:</strong>
                        <span>₱{{ $part->price }}</span>
                    </div>

                </div>


            <div style="margin-top: 1.5rem; text-align: center;">
                <a href="{{ route('parts.index') }}"
                    style="display: inline-block; padding: 0.7rem 1.5rem; border-radius: 6px; background: linear-gradient(45deg, var(--accent-neon), var(--accent-green)); color: var(--primary); font-weight: bold; text-decoration:none; transition: transform 0.2s, box-shadow 0.2s;">
                    Back
                </a>
            </div>
        </fieldset>
    </div>
</x-layout>
