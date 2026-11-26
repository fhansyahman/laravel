<?php

/*
|--------------------------------------------------------------------------
| Data Portofolio
|--------------------------------------------------------------------------
| Semua isi website diambil dari file ini. Untuk menambah pendidikan,
| pengalaman, organisasi, atau sertifikasi baru, cukup tambahkan item
| ke array yang sesuai — halaman akan menampilkannya otomatis.
*/

return [

    'profile' => [
        'name'     => 'Farhan Firmansyah',
        'title'    => 'Fresh Graduate S1 Teknologi Informasi',
        'location' => 'Bondowoso, Jawa Timur',
        'phone'    => '085136511712',
        'email'    => 'farhanfirmansyah23@gmail.com',
        'linkedin' => 'https://www.linkedin.com/in/farhan-firmansyah-a83383220/',
        'summary'  => 'Fresh graduate S1 Teknologi Informasi Universitas Jember. Memiliki pengalaman dalam menganalisis data, '
                    . 'menyelesaikan proyek secara berkelompok, dan menggunakan teknologi untuk mendukung pekerjaan. '
                    . 'Terbiasa bekerja dengan target dan tenggat waktu, berkoordinasi lintas tim, serta cepat mempelajari hal baru. '
                    . 'Teliti, bertanggung jawab, dan siap berkontribusi serta berkembang di berbagai bidang pekerjaan.',
    ],

    'education' => [
        [
            'institution' => 'Universitas Jember',
            'degree'      => 'S1 Teknologi Informasi',
            'start'       => 'Agustus 2021',
            'end'         => 'Oktober 2026',
            'gpa'         => '3,86',
            'location'    => 'Jember, Jawa Timur',
            'photo'       => 'https://mamp.one/wp-content/uploads/2024/09/image-resources2.jpg',
            // 'description' => 'Opsional: tambahkan keterangan, misalnya judul skripsi.',
        ],
    ],

    'experiences' => [
        [
            'slug'     => 'ibm-advanced-ai-internship',
            'role'     => 'Intern – IBM Advanced AI',
            'company'  => 'Infinite Learning Indonesia',
            'type'     => 'Magang',
            'location' => 'Batam, Kepulauan Riau',
            'start'    => 'Februari 2024',
            'end'      => 'Juli 2024',
            'summary'  => 'Program internship berbasis proyek dengan fokus Artificial Intelligence, Machine Learning, dan pengolahan data.',
            'highlights' => [
                'Mengikuti program internship IBM Advanced AI berbasis proyek dengan fokus pada Artificial Intelligence, Machine Learning, dan pengolahan data.',
                'Mengembangkan chatbot berbasis AI untuk membantu identifikasi awal kondisi kesehatan mental berdasarkan informasi yang diberikan pengguna.',
            ],
            'tags' => ['Artificial Intelligence', 'Machine Learning', 'Chatbot', 'Pengolahan Data'],
        ],
        [
            'slug'     => 'revou-studi-independen',
            'role'     => 'Studi Independen – Data Analytics & Software Engineering',
            'company'  => 'RevoU (Section Palembang)',
            'type'     => 'Studi Independen Kampus Merdeka',
            'location' => 'Setiabudi, Jakarta Selatan',
            'start'    => 'Agustus 2023',
            'end'      => 'Desember 2023',
            'summary'  => 'Pembelajaran berbasis proyek di bidang Data Analytics dan Software Engineering.',
            'highlights' => [
                'Mengikuti program Studi Independen Kampus Merdeka dengan fokus pada Data Analytics dan Software Engineering melalui pembelajaran berbasis proyek.',
                'Mengembangkan website layanan pengiriman hewan peliharaan PawShip, mencakup perancangan dan pengembangan fitur sesuai kebutuhan pengguna.',
                'Mengolah dan menganalisis data penjualan, mulai dari membersihkan data mentah hingga menghasilkan informasi yang terstruktur dan siap dianalisis.',
                'Menganalisis data untuk mengidentifikasi produk paling sering dibeli, tren harga pemasaran, serta pola penjualan sebagai dasar insight bisnis.',
            ],
            'tags' => ['Data Analytics', 'Data Cleaning', 'Web Development', 'Business Insight'],
        ],
    ],

    'organizations' => [
        [
            'role'   => 'Anggota Divisi Acara',
            'name'   => 'Festival Technology',
            'org'    => 'Himpunan Mahasiswa Teknologi Informasi Universitas Jember',
            'period' => 'Juli 2022',
            'highlights' => [
                'Membantu persiapan dan pelaksanaan kegiatan Festival Technology.',
                'Berkoordinasi dengan anggota panitia untuk mendukung kelancaran acara.',
            ],
        ],
        [
            'role'   => 'Anggota Divisi Acara',
            'name'   => 'Information Technology Competition (ITEC)',
            'org'    => 'Himpunan Mahasiswa Teknologi Informasi Universitas Jember',
            'period' => 'Juni 2022',
            'highlights' => [
                'Membantu persiapan dan pelaksanaan kegiatan kompetisi teknologi informasi.',
                'Bekerja sama dengan panitia dalam mendukung kebutuhan pelaksanaan acara.',
            ],
        ],
        [
            'role'   => 'Anggota',
            'name'   => 'Organisasi Desain Grafis',
            'org'    => 'SMAN 2 Bondowoso',
            'period' => 'Juni 2019 – Maret 2021',
            'highlights' => [
                'Mengembangkan kemampuan editing dan desain grafis.',
                'Membuat dan mengolah materi visual untuk kebutuhan kegiatan.',
            ],
        ],
    ],

    'skills' => [
        'Analisis & Pelaporan' => ['Analisis data', 'Pengolahan data', 'Penyusunan laporan & insight'],
        'Aplikasi & Teknologi' => ['Microsoft Word', 'Microsoft Excel', 'Microsoft PowerPoint', 'Google Workspace'],
        'Kreatif'              => ['Desain grafis', 'Canva', 'Adobe Photoshop', 'Figma'],
        'Interpersonal'        => ['Komunikasi', 'Kerja sama tim', 'Koordinasi', 'Pemecahan masalah', 'Manajemen waktu', 'Adaptasi'],
    ],

    // Link diambil dari CV. Jika 'url' diisi null, tombol "Lihat" tidak ditampilkan.
    // Catatan: dua link LinkedIn (media.licdn.com) punya masa berlaku; ganti dengan link Google Drive bila sudah tidak bisa dibuka.
    'certifications' => [
        [
            'name'   => 'Studi Independen Data Analytics & Software Engineering',
            'issuer' => 'RevoU',
            'year'   => '2023',
            'url'    => 'https://media.licdn.com/dms/image/v2/D562DAQFS6y5WGKxTfg/profile-treasury-image-shrink_1920_1920/B56Z8pgzAkKcAk-/0/1783107891489?e=1795071600&v=beta&t=r25Q7nVSSN5HIEOsg0CxzAENlAC-e3ugjH3Cbow-QLI',
        ],
        [
            'name'   => 'IBM Advanced AI Internship',
            'issuer' => 'Infinite Learning Indonesia',
            'year'   => '2024',
            'url'    => 'https://media.licdn.com/dms/image/v2/D562DAQEeeJJToXr2QA/profile-treasury-image-shrink_1280_1280/B56Z8piO45G4Ac-/0/1783108267840?e=1795071600&v=beta&t=e-2tpxkkTY-pR8GQ-eDOe7YwGEz7rwR0xAVZvbMkvKo',
        ],
        [
            'name'   => 'TOEFL ITP: 467',
            'issuer' => 'TOEFL ITP',
            'year'   => '2026',
            'url'    => 'https://drive.google.com/file/d/1V6tVNHfZrcOLuNapJrcrO-zk_LcPSDkR/view?usp=sharing',
        ],
    ],

];
