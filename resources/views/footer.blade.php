<!-- Footer Keren -->
<footer class="custom-footer" data-aos="fade-up">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                <i class="fas fa-code me-2"></i>
                <strong>Staff Management System</strong>
                <br>
                <small>v1.0.0</small>
            </div>
            <div class="col-md-4 text-center mb-3 mb-md-0">
                <i class="fas fa-copyright me-1"></i> 
                2025 Developed By: 
                <strong class="text-warning">Aqila Diliansyah Putra</strong>
                <br>
                <small>
                    <i class="fas fa-id-card me-1"></i> NIM: 0110225025 | 
                    <i class="fas fa-university me-1"></i> STT Nurul Fikri
                </small>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <a href="#" class="text-white me-3" id="backToTop">
                    <i class="fas fa-arrow-up"></i> Back to Top
                </a>
                <a href="https://github.com" target="_blank" class="text-white me-3">
                    <i class="fab fa-github"></i>
                </a>
                <a href="https://instagram.com" target="_blank" class="text-white">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Back to Top Button
    document.getElementById('backToTop')?.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

<style>
    .custom-footer {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        color: white;
        padding: 20px 0;
        border-radius: 20px 20px 0 0;
        margin-top: 30px;
    }
    
    .custom-footer a {
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .custom-footer a:hover {
        color: #ffd700 !important;
        transform: translateY(-2px);
        display: inline-block;
    }
    
    @media (max-width: 768px) {
        .custom-footer {
            text-align: center;
        }
    }
</style>