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
        <fieldset style="color: var(--accent-neon); border: 1px solid var(--accent-neon); background: var(--card-bg); border-radius: 8px; padding: 1.5rem;">
            <legend style="color: var(--accent-neon); padding: 0 10px; font-weight:bold; font-size:35px; text-align:center; margin-left: auto; margin-right: auto;">
                Increase Stock
            </legend>

            <form action="{{ route('parts.increase.update', $part->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                @csrf

                <!-- Current Quantity (read-only) -->
                <label style="color: var(--accent-neon); margin-bottom:-10px; text-align:left;">Current Quantity</label>
                <input type="number" value="{{ $part->quantity }}" readonly
                    style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

                <!-- Amount to Add -->
                <label style="color: var(--accent-neon); margin-bottom:-10px; text-align:left;">Add Quantity</label>
                <input type="number" name="amount" placeholder="Enter quantity to add" required min="1"
                    style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <button type="submit"
                        style="flex:1; padding: 0.7rem; border-radius: 6px; background: linear-gradient(45deg, var(--accent-neon), var(--accent-green)); color: var(--primary); font-weight: bold;">
                        Increase Stock
                    </button>

                    <a href="{{ route('parts.index') }}"
                        style="flex:1; text-align:center; padding: 0.7rem; border-radius: 6px; background: var(--card-bg); border: 1px solid var(--accent-neon); color: var(--accent-neon); font-weight:bold; text-decoration:none;">
                        Cancel
                    </a>
                </div>
            </form>
        </fieldset>
    </div>
</x-layout>
