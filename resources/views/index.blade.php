<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Aplikasi Manajemen Staff Terbaru">
    <meta name="author" content="STT-NF">
    <title>Laravel Staff Management </title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .container-fluid {
            max-width: 1400px;
            margin: auto;
        }
        
        /* Header Style */
        .custom-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px 20px 0 0;
            padding: 30px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .custom-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            animation: slideInDown 0.8s ease;
        }
        
        .custom-header p {
            font-size: 1.1rem;
            opacity: 0.95;
            animation: slideInUp 0.8s ease;
        }
        
        /* Menu/Navbar Style */
        .custom-navbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 0 0 20px 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 10px 20px;
        }
        
        .custom-navbar .navbar-brand {
            font-weight: 700;
            color: #667eea;
            font-size: 1.5rem;
        }
        
        .custom-navbar .nav-link {
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0 5px;
        }
        
        .custom-navbar .nav-link:hover {
            color: #667eea;
            transform: translateY(-2px);
        }
        
        /* Card Style */
        .card-custom {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }
        
        .card-custom:hover {
            transform: translateY(-5px);
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            font-weight: 600;
        }
        
        /* Sidebar Style */
        .sidebar-custom {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .sidebar-custom .card-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .sidebar-custom .list-group-item {
            border: none;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }
        
        .sidebar-custom .list-group-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding-left: 30px;
        }
        
        .sidebar-custom .list-group-item a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }
        
        .sidebar-custom .list-group-item:hover a {
            color: white;
        }
        
        /* Footer Style */
        .custom-footer {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 0 0 20px 20px;
            padding: 20px;
            text-align: center;
            color: white;
            margin-top: 20px;
        }
        
        /* Table Style */
        .table-custom {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .table-custom thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .table-custom thead th {
            padding: 15px;
            font-weight: 600;
            border: none;
        }
        
        .table-custom tbody tr {
            transition: all 0.3s ease;
        }
        
        .table-custom tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
        }
        
        /* Button Style */
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
            color: white;
        }
        
        /* Animations */
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Scroll to Top Button */
        #scrollTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 20px;
            cursor: pointer;
            display: none;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        #scrollTop:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }
        
        /* Loading Spinner */
        #loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }
        
        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .custom-header h1 {
                font-size: 1.5rem;
            }
            .custom-navbar .navbar-nav {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

<!-- Loading Spinner -->
<div id="loading">
    <div class="spinner"></div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12" data-aos="fade-down">
            @include('header')
        </div>
    </div>
    <div class="row">
        <div class="col-12" data-aos="fade-down" data-aos-delay="100">
            @include('menu')
        </div>
    </div>
    <div class="row">
        <div class="col-md-8" data-aos="fade-right" data-aos-delay="200">
            @yield('content')
        </div>
        <div class="col-md-4" data-aos="fade-left" data-aos-delay="200">
            @include('sidebar')
        </div>
    </div>
    <div class="row">
        <div class="col-12" data-aos="fade-up" data-aos-delay="300">
            @include('footer')
        </div>
    </div>
</div>

<!-- Scroll to Top Button -->
<button id="scrollTop" title="Go to top">
    <i class="fas fa-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize AOS Animation
    AOS.init({
        duration: 1000,
        once: true
    });
    
    // Scroll to Top Button
    const scrollBtn = document.getElementById('scrollTop');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollBtn.style.display = 'block';
        } else {
            scrollBtn.style.display = 'none';
        }
    });
    
    scrollBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Loading Spinner
    document.addEventListener('DOMContentLoaded', () => {
        const loading = document.getElementById('loading');
        loading.style.display = 'flex';
        setTimeout(() => {
            loading.style.display = 'none';
        }, 800);
    });
    
    // Show loading saat klik link
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', (e) => {
            if (link.href && !link.href.includes('#') && link.target !== '_blank') {
                const loading = document.getElementById('loading');
                loading.style.display = 'flex';
            }
        });
    });
</script>

</body>
</html>