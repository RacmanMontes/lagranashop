<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }


    body {
        line-height: 1.6;
        color: #333;
    }

    /* Navigation */
    nav {
        position: fixed;
        width: 100%;
        background: url('https://scontent-hkg1-1.xx.fbcdn.net/v/t39.30808-6/485354334_1174881764091439_3521627357409228021_n.jpg?stp=dst-jpg_s1080x2048_tt6&_nc_cat=101&ccb=1-7&_nc_sid=bdeb5f&_nc_eui2=AeFTIESKATDLnyK0e49E1X2AwJ5m5JUbJZXAnmbklRsllYBwO18GogNbAz8cVXGAFxv86z92N6-Yd3EirfYepu_1&_nc_ohc=QNeBOW1osTsQ7kNvwH-LBv2&_nc_oc=AdkbdJoPm35-PyoqGZxJzNtg-pTKD_YtWurfPvS0bTlJ_AxglfOsZrxAPr1UmNeWJa7NbOcUPWNjJ09px-AOlmsW&_nc_zt=23&_nc_ht=scontent-hkg1-1.xx&_nc_gid=Oj6ygjOihxg49KsLaV1Plg&oh=00_Afnpufc6C2CdZfkJ4PQBOshOl-BKwDkOvw8fKPC0w3O9PA&oe=69359987') no-repeat center center/cover;
        padding: 1rem 2rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        z-index: 1000;
    }

    nav ul {
        list-style: none;
        display: flex;
        justify-content: flex-end;
    }

    nav ul li {
        margin-left: 2rem;
    }

    nav ul li a {
        text-decoration: none;
        color: #333;
        font-weight: 600;
        transition: color 0.3s;
    }

    nav ul li a:hover {
        color: #3498db;
    }

header {
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('https://scontent.fcrk3-2.fna.fbcdn.net/v/t39.30808-6/485354334_1174881764091439_3521627357409228021_n.jpg?stp=dst-jpg_s1080x2048_tt6&_nc_cat=101&ccb=1-7&_nc_sid=bdeb5f&_nc_eui2=AeFTIESKATDLnyK0e49E1X2AwJ5m5JUbJZXAnmbklRsllYBwO18GogNbAz8cVXGAFxv86z92N6-Yd3EirfYepu_1&_nc_ohc=HoIhMoXhTKsQ7kNvwHPCvl8&_nc_oc=Adl8mW9cOYVYVM8hafnNR2dkh_uG5SxPKiQhNNciRrvPimq8yeYBOzkAbDKcf2SvA4I&_nc_zt=23&_nc_ht=scontent.fcrk3-2.fna&_nc_gid=l1y6K8YmN3gpOj8-QOoBnQ&oh=00_AfjAWrQBEp4bIFOekvuL4zoHG5-cAleytiiH6yBXNiU24w&oe=692DB087') no-repeat center center/cover;
    color: #fff;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 0 2rem;
}


    header h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
        animation: fadeInUp 1s ease forwards;
    }

    header p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        animation: fadeInUp 1.2s ease forwards;
    }

    .btn {
        background: #fff;
        color: #2980b9;
        padding: 0.8rem 2rem;
        border-radius: 50px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s ease;
        animation: fadeInUp 1.5s ease forwards;
    }

    .btn:hover {
        background: #2980b9;
        color: #fff;
    }

    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* Sections */
    section {
        padding: 5rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    section h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 3rem;
        color: #2980b9;
    }

    .features {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
        gap: 2rem;
    }

    .feature-card {
        background: #fff;
        flex: 1 1 250px;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        text-align: center;
        transition: transform 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-10px);
    }

    .feature-card i {
        font-size: 2.5rem;
        color: #3498db;
        margin-bottom: 1rem;
    }

    .feature-card h3 {
        margin-bottom: 1rem;
    }

    .feature-card p {
        font-size: 0.95rem;
        color: #555;
    }

    /* Footer */
    footer {
        background: #2c3e50;
        color: #fff;
        text-align: center;
        padding: 2rem;
    }

    /* Responsive */
    @media(max-width:768px){
        nav ul {
            flex-direction: column;
            align-items: center;
        }
        nav ul li {
            margin: 1rem 0;
        }

        .features {
            flex-direction: column;
            align-items: center;
        }
    }

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


</head>
<body>


<header>
    <h1>Inventory Management System</h1>
    <p>Manage your stock efficiently and make smarter business decisions.</p>
    <a href="{{route('show.login')}}" class="btn">Get Started</a>
</header>

<section id="features">
    <h2>Features</h2>
    <div class="features">
        <div class="feature-card">
            <i class="fas fa-boxes"></i>
            <h3>Product Management</h3>
            <p>Add, update, and track all your inventory items easily with detailed reports.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-chart-line"></i>
            <h3>Analytics & Reports</h3>
            <p>Monitor stock levels and generate reports to optimize your inventory decisions.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-user-shield"></i>
            <h3>Secure Access</h3>
            <p>Control user access with roles and permissions for safe and organized management.</p>
        </div>
    </div>
</section>

<section id="about">
    <h2>About Our System</h2>
    <p style="text-align:center; max-width:700px; margin:0 auto;">Our Inventory Management System is designed for small to medium businesses to track stock efficiently, reduce waste, and improve operational efficiency. Easy to use, modern interface, and secure by design.</p>
</section>





</body>
</html>
