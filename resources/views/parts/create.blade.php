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
        <fieldset style="color: var(--accent-neon); border: 1px solid var(--accent-neon);  background: var(--card-bg); border-radius: 8px; padding: 1.5rem;">
            <legend style="color: var(--accent-neon); padding: 0 10px; font-weight:bold; font-size:35px; text-align:center; margin-left: auto; margin-right: auto;">
                Add Part
            </legend>

            <form action="{{ route('parts.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                @csrf

                <label style="color: var(--accent-neon); margin-bottom:-10px; text-align:left;">Name</label>
                <input name="name" required placeholder="Enter part name"
                    style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

                <label style="color: var(--accent-neon); margin-bottom:-10px; text-align:left;">Brand</label>
                <input name="brand" required placeholder="Enter part brand"
                    style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

                <label style="color: var(--accent-neon); margin-bottom:-10px; text-align:left;">Model</label>
                <input name="model" required placeholder="Enter part model"
                    style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

                <label style="color: var(--accent-neon); margin-bottom:-10px; text-align:left;">Quantity</label>
                <input name="quantity" type="number" required placeholder="Enter part quantity"
                    style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

                <label style="color: var(--accent-neon); margin-bottom:-10px; text-align:left;">Price</label>
                <input name="price" type="number" step="0.01" required placeholder="Enter part price"
                    style="padding: 0.6rem 1rem; border-radius: 6px; border: 1px solid var(--accent-neon); background: var(--card-bg); color: var(--accent-neon);">

                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <button type="submit"
                        style="flex:1; padding: 0.7rem; border-radius: 6px; background: linear-gradient(45deg, #ff4444, var(--accent-neon)); color: var(--primary); font-weight: bold;">
                        Save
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
