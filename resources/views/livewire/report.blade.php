<div>

    
    <div class="topbar" style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:1rem;
       
        border-bottom:1px solid #ccc;
        position: sticky;
        top: 0;
        z-index: 1000;
    ">
        <div class="logo">
            <i class="fas fa-chart-bar" style="margin-right:0.5rem;"></i>
            <span>Reports</span>
        </div>
        <div class="user-info">
            <span>Hi there, {{ auth()->user()->name ?? 'Guest' }}</span>
        </div>
    </div>

   
    <x-slot:print>
        <div id="print" style="padding: 2rem; border: 1px solid black; display: none;">
            <h2 style="text-align:center;">Parts Inventory Report</h2>
            <table style="border-collapse: collapse; width: 100%;">
                <thead style="background-color: #f2f2f2;">
                    <tr>
                        <th style="border: 1px solid black;">Part Name</th>
                        <th style="border: 1px solid black;">Brand</th>
                        <th style="border: 1px solid black;">Model</th>
                        <th style="border: 1px solid black;">Quantity</th>
                        <th style="border: 1px solid black;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parts as $part)
                        <tr>
                            <td style="border: 1px solid black;">{{ $part->name }}</td>
                            <td style="border: 1px solid black;">{{ $part->brand }}</td>
                            <td style="border: 1px solid black;">{{ $part->model }}</td>
                            <td style="border: 1px solid black;">{{ $part->quantity }}</td>
                            <td style="border: 1px solid black;">₱{{ number_format($part->price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-slot:print>

    
    <div class="tb-content" style="padding: 2rem; height: calc(100vh - 70px); overflow-y: auto;">
        <h2 class="report-title">Parts Inventory Report</h2>
        <table class="report-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="border:1px solid black;">Part Name</th>
                    <th style="border:1px solid black;">Brand</th>
                    <th style="border:1px solid black;">Model</th>
                    <th style="border:1px solid black;">Quantity</th>
                    <th style="border:1px solid black;">Price</th>
                    <th style="border:1px solid black;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($parts as $part)
                    <tr>
                        <td style="border:1px solid black;">{{ $part->name }}</td>
                        <td style="border:1px solid black;">{{ $part->brand }}</td>
                        <td style="border:1px solid black;">{{ $part->model }}</td>
                        <td style="border:1px solid black; text-align:center;">{{ $part->quantity }}</td>
                        <td style="border:1px solid black; text-align:right;">₱{{ number_format($part->price, 2) }}</td>
                        <td style="border:1px solid black; text-align:center;">
                            <button wire:click="increase({{ $part->id }})" class="qty-btn">+QTY</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:1rem; text-align:center;">
            <button onclick="printDiv('print')" class="print-btn">Print Report</button>
        </div>
    </div>

</div>

<script>
function printDiv(divId) {
    var printContents = document.getElementById(divId).innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}
</script>
