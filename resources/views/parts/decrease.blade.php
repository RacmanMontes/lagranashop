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
        <fieldset style="color: var(--accent-neon); background: var(--card-bg); border: 1px solid var(--accent-neon); border-radius: 8px; padding: 1.5rem; ">
            <legend style="color: var(--accent-neon);  padding: 0 10px; text-align:center; margin-left: auto; margin-right: auto; font-weight:bold; font-size:35px; " >Dispense Stock</legend>

            <form action="{{ route('parts.dispense.update', $part->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
    @csrf

    <label style="color: var(--accent-neon); text-align:left; margin-bottom:-10px;">Current Quantity</label>
    <input type="number" value="{{ $part->quantity }}" readonly
        style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

    <label style="color: var(--accent-neon); text-align:left; margin-bottom:-10px;">Buyer Name</label>
    <input type="text" name="buyer_name" required placeholder="Enter buyer name"
        style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

    <label style="color: var(--accent-neon); text-align:left; margin-bottom:-10px;">Address</label>
    <input type="text" name="address" required placeholder="Enter buyer address"
        style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

    <label style="color: var(--accent-neon); text-align:left; margin-bottom:-10px;">Contact</label>
    <input type="text" name="contact" required placeholder="Enter buyer contact"
        style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

    <label style="color: var(--accent-neon); text-align:left; margin-bottom:-10px;">Dispense Quantity</label>
    <input type="number" name="amount" required min="1" max="{{ $part->quantity }}"
        style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
        <button type="submit"
            style="flex:1; padding: 0.7rem; border-radius: 6px; background: linear-gradient(45deg, #ff4444, var(--accent-neon)); color: var(--primary); font-weight: bold;">
            Dispense Stock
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
