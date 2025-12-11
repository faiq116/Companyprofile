<?php
// This is the script.php file content
?>
<!-- Scroll Top -->
<a href="#" id="scroll-top" class="modern-scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Vendor JS Files -->
<script src="../frontend/user.tamplate/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../frontend/user.tamplate/assets/vendor/php-email-form/validate.js"></script>
<script src="../frontend/user.tamplate/assets/vendor/aos/aos.js"></script>
<script src="../frontend/user.tamplate/assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="../frontend/user.tamplate/assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="../frontend/user.tamplate/assets/vendor/purecounter/purecounter_vanilla.js"></script>

<!-- Main JS File -->
<script src="../frontend/user.tamplate/assets/js/main.js"></script>

<style>
    /* Scroll Top Button */
    .modern-scroll-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        text-decoration: none;
        z-index: 999;
        box-shadow: var(--shadow-lg);
        transition: var(--transition);
        opacity: 0;
        visibility: hidden;
    }

    .modern-scroll-top.show {
        opacity: 1;
        visibility: visible;
    }

    .modern-scroll-top:hover {
        background: var(--primary-dark);
        transform: translateY(-5px);
    }

    .modern-scroll-top i {
        font-size: 1.5rem;
    }
</style>

<script>
    // Scroll to top button functionality
    document.addEventListener('DOMContentLoaded', function() {
        const scrollTopButton = document.getElementById('scroll-top');

        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollTopButton.classList.add('show');
            } else {
                scrollTopButton.classList.remove('show');
            }
        });

        scrollTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    });
</script>

</body>

</html>