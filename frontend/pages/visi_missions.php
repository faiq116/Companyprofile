<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="mb-4 headmaster-name">Visi Misi SMK Negeri 1 Sanden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
       

        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .visi-misi-section {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 5rem 0;
        }

        .section-title {
            color: var(--primary);
            font-size: 2.5rem;
            margin-bottom: 1rem;
            position: relative;
            padding-bottom: 15px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 70px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            max-width: 90%;
        }

        .visi-misi-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 25px;
        }

        .visi-misi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            border: none;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .card-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .card-body {
            padding: 2rem;
            background: white;
            line-height: 1.8;
            font-size: 1.05rem;
        }

        .visi-card .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, #34495e 100%);
        }

        .misi-card .card-header {
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
        }

        .decorative-arrow {
            color: var(--secondary);
            opacity: 0.2;
            margin-top: 2rem;
        }

        .card-icon {
            font-size: 1.8rem;
            margin-right: 15px;
        }

        .misi-list {
            list-style-type: none;
            padding-left: 0;
        }

        .misi-list li {
            margin-bottom: 12px;
            padding-left: 30px;
            position: relative;
        }

        .misi-list li:before {
            content: "•";
            color: var(--secondary);
            font-size: 24px;
            position: absolute;
            left: 0;
            top: -4px;
        }

        @media (max-width: 992px) {
            .section-title {
                font-size: 2rem;
            }

            .decorative-arrow {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- Visi Misi Section -->
    <section id="visimisi" class="visi-misi-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Header Section -->
                <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-up">
                    <h2 class="section-title fw-bold mb-4 headmaster-name">Visi & Misi SMK Negeri 1 Sanden</h2>
                    <p class="section-subtitle text-muted">Berikut adalah visi dan misi yang menjadi pedoman dalam penyelenggaraan pendidikan di SMK Negeri 1 Sanden.</p>
                    <div class="decorative-arrow d-none d-lg-block" data-aos="fade-up" data-aos-delay="200">
                        <svg width="200" height="211" viewBox="0 0 200 211" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M198.804 194.488C189.279 189.596 179.529 185.52 169.407 182.07L169.384 182.049C169.227 181.994 169.07 181.939 168.912 181.884C166.669 181.139 165.906 184.546 167.669 185.615C174.053 189.473 182.761 191.837 189.146 195.695C156.603 195.912 119.781 196.591 91.266 179.049C62.5221 161.368 48.1094 130.695 56.934 98.891C84.5539 98.7247 112.556 84.0176 129.508 62.667C136.396 53.9724 146.193 35.1448 129.773 30.2717C114.292 25.6624 93.7109 41.8875 83.1971 51.3147C70.1109 63.039 59.63 78.433 54.2039 95.0087C52.1221 94.9842 50.0776 94.8683 48.0703 94.6608C30.1803 92.8027 11.2197 83.6338 5.44902 65.1074C-1.88449 41.5699 14.4994 19.0183 27.9202 1.56641C28.6411 0.625793 27.2862 -0.561638 26.5419 0.358501C13.4588 16.4098 -0.221091 34.5242 0.896608 56.5659C1.8218 74.6941 14.221 87.9401 30.4121 94.2058C37.7076 97.0203 45.3454 98.5003 53.0334 98.8449C47.8679 117.532 49.2961 137.487 60.7729 155.283C87.7615 197.081 139.616 201.147 184.786 201.155L174.332 206.827C172.119 208.033 174.345 211.287 176.537 210.105C182.06 207.125 187.582 204.122 193.084 201.144C193.346 201.147 195.161 199.887 195.423 199.868C197.08 198.548 193.084 201.144 195.528 199.81C196.688 199.192 197.846 198.552 199.006 197.935C200.397 197.167 200.007 195.087 198.804 194.488ZM60.8213 88.0427C67.6894 72.648 78.8538 59.1566 92.1207 49.0388C98.8475 43.9065 106.334 39.2953 114.188 36.1439C117.295 34.8947 120.798 33.6609 124.168 33.635C134.365 33.5511 136.354 42.9911 132.638 51.031C120.47 77.4222 86.8639 93.9837 58.0983 94.9666C58.8971 92.6666 59.783 90.3603 60.8213 88.0427Z" fill="currentColor"></path>
                        </svg>
                    </div>
                </div>

                <!-- Content Section -->
                <div class="col-lg-7" data-aos="fade-up" data-aos-delay="300">
                    <?php
                    // Simulasi data dari database (untuk contoh)
                    // Dalam implementasi nyata, data ini akan diambil dari database
                    $visiData = ['text' => 'Tervujudnya sekolah yang berkualitas menghasilkan lulusan beriman, taqwa, berakhlaq mulla, betbudaya, unggul, tangguh, professional, bersertifikat standar Nasional dan Internasional'];

                    $misiData = ['text' => "Melaksanakan pendidikan sesuai dengan Standar Nasional Pendidikan SNP.\nMelaksanakan Pendidikan bidan kemartiiman sesuai standar STCW-IMO.\nMelaksanakan pembelajaran yang berbasis sains, teknologi dan budaya.\nMengimplementasikan iman, taqwa dan nilai-nilai karakter, budaya dalam kehidupan sehari-hari.\nMenyelenggarakan pendidikan pelatihan bersertifikasi Nasional dan internasional, menumbahkan sikap profesional dalam keunggulan berprestasi dan bekerja.\nMenetapkan pola pembinaan mental kedisipihan untuk memiliki ketangguhan fisik dan mental untuk bekerja"];
                    ?>

                    <!-- Visi Card -->
                    <div class="visi-misi-card visi-card">
                        <div class="card-header d-flex align-items-center">
                            <div class="card-icon">
                                <i class="fas fa-bullseye text-white"></i>
                            </div>
                            <h3 class="mb-0 text-light">Visi</h3>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><?= htmlspecialchars($visiData['text'] ?? 'Belum ada data visi') ?></p>
                        </div>
                    </div>

                    <!-- Misi Card -->
                    <div class="visi-misi-card misi-card">
                        <div class="card-header d-flex align-items-center">
                            <div class="card-icon">
                                <i class="fas fa-tasks text-white"></i>
                            </div>
                            <h3 class="mb-0 text-light">Misi</h3>
                        </div>
                        <div class="card-body">
                            <?php
                            // Memisahkan teks misi menjadi array
                            $misiItems = explode("\n", $misiData['text'] ?? '');
                            if (!empty($misiItems) && $misiItems[0] !== '') :
                            ?>
                                <ul class="misi-list">
                                    <?php foreach ($misiItems as $item) : ?>
                                        <li><?= htmlspecialchars(trim($item)) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else : ?>
                                <p class="card-text">Belum ada data misi</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi AOS
            AOS.init({
                duration: 1000,
                once: true
            });
        });
    </script>
</body>

</html>