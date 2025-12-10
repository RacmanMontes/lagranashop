<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>authentication</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('css/auth.css')}}">
   
</head>
<body>
   
    <canvas class="matrix-bg" id="matrixCanvas"></canvas>
    
    

    <div class="container" id="container">
   {{ $slot }}
    </div>


 <script src="{{asset('js/auth.js')}}"></script>
</body>
</html>