<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cellphone Parts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    @livewireStyles
</head>
<body>
    <canvas class="matrix-bg" id="matrixCanvas"></canvas>

    <div class="container">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href=""><img src="{{ asset('images/log.png') }}" style="height: 200px; margin-left: -20px;"></a>
            </div>

            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('parts.index') }}">
                        <i class="fas fa-puzzle-piece"></i> Parts
                    </a>
                </li>

                <li>
                    <a href="{{route('reports')}}">
                        <i class="fas fa-chart-bar"></i> Report
                    </a>
                </li>
                  <li>
                    <a href="{{ route('dispense.logs') }}">
                        <i class="fas fa-history"></i> Logs
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-bed"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <main class="content">
            {{ $slot }}
             {{ $print ?? '' }}
        </main>
    </div>

    <script src="{{ asset('js/layout.js') }}"></script>
    @livewireScripts
</body>
</html>



