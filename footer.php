</main>

<!-- FOOTER ANIMASI -->
<footer class="bg-dark text-white mt-5">
    <style>
        footer {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .footer-section h5 {
            position: relative;
            padding-bottom: 10px;
            font-weight: 700;
        }

        .footer-section h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--accent-color);
            border-radius: 2px;
        }

        .footer-link {
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }

        .footer-link:hover {
            color: #ff6b6b;
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background-color: #ff6b6b;
            transform: translateY(-5px);
        }
    </style>

    <div class="container py-5">
        <div class="row">
            <!-- Company Info -->
            <div class="col-md-4 mb-4">
                <div class="footer-section">
                    <h5>MI Politeknik</h5>
                    <p>Program Studi Manajemen Informatika Politeknik Negeri Medan berkomitmen menghasilkan lulusan berkualitas.</p>
                    <div class="social-icons">
                        <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" title="Twitter"><i class="bi bi-twitter"></i></a>
                        <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 mb-4">
                <div class="footer-section">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="footer-link">Home</a></li>
                        <li><a href="pages/about.php" class="footer-link">Tentang Kami</a></li>
                        <li><a href="pages/visi_misi.php" class="footer-link">Visi & Misi</a></li>
                        <li><a href="pages/artikel_list.php" class="footer-link">Artikel</a></li>
                    </ul>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-md-4 mb-4">
                <div class="footer-section">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-telephone"></i> +62-61-7862222</li>
                        <li><i class="bi bi-envelope"></i> info@polimdn.ac.id</li>
                        <li><i class="bi bi-geo-alt"></i> Medan, Sumatera Utara</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom text-center">
            <p class="mb-0">&copy; 2024 MI Politeknik Negeri Medan. All rights reserved.</p>
            <p class="small mt-2">Dibuat dengan <span style="color: #ff6b6b;">❤</span> oleh Tim Pengembang</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS Offline -->
<script src="assets/js/bootstrap.bundle.min.js"></script>

<!-- Optional: Smooth Scroll polyfill dan animasi tambahan -->
<script>
    // smooth scroll buat anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // fade in element pas di scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.card, .product-card, [data-animate]').forEach(el => {
        observer.observe(el);
    });
</script>

</body>
</html>
