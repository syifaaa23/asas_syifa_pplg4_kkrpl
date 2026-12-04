
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 4 Tasikmalaya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        /* NAVBAR */
        header {
            height: 48px;
            background: #24e1df;
            display: flex;
            align-items: center;
            padding: 0 25px;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        .logo img {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 35px;
        }

        nav a {
            text-decoration: none;
            color: black;
            font-size: 12px;
            font-weight: bold;
            padding: 16px 0;
        }

        nav a:hover,
        nav a.active {
            border-bottom: 2px solid #333;
        }

        /* BACKGROUND UTAMA */
        main {
            min-height: calc(100vh - 48px);
            background: #898e89;
            padding: 25px 20px;
        }

        /* DASHBOARD */
        .dashboard-box {
            background: #c4c4c4;
            width: 100%;
            min-height: 280px;
            padding: 20px;
            border-radius: 5px;
        }

        .dashboard-content {
            background: #eeeeee;
            padding: 25px;
            border-radius: 5px;
        }

        .dashboard-content h3 {
            font-size: 17px;
            margin-bottom: 10px;
        }

        .dashboard-content p {
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 18px;
            text-align: justify;
        }

        .judul {
            font-size: 16px;
            margin-bottom: 15px;
        }

        /* DATA GURU */
        .table-box {
            background: #c4c4c4;
            padding: 20px;
            border-radius: 5px;
            min-height: 190px;
        }

        .table-box table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 11px;
        }

        .table-box th {
            background: #eeeeee;
            text-align: left;
            font-weight: bold;
        }

        .table-box th,
        .table-box td {
            padding: 10px 8px;
            border: 1px solid #dddddd;
        }

        .table-box tr:hover {
            background: #e6fafa;
        }

        /* PROFIL */
        .profile-box {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 20px;
            min-height: 280px;
        }

        .profile-box img {
            width: 130px;
            height: 155px;
            object-fit: cover;
        }

        .profile-info {
            font-size: 12px;
            line-height: 2;
        }

        .profile-info p {
            font-weight: bold;
        }

        /* RESPONSIVE */
        @media(max-width: 600px) {
            header {
                padding: 8px 12px;
                height: auto;
                flex-wrap: wrap;
                gap: 10px;
            }

            nav {
                width: 100%;
                justify-content: space-around;
                gap: 10px;
            }

            nav a {
                font-size: 10px;
            }

            main {
                padding: 15px 10px;
            }

            .dashboard-content {
                padding: 15px;
            }

            .table-box {
                overflow-x: auto;
            }

            .table-box table {
                min-width: 600px;
            }

            .profile-box {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="logo">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo Sekolah">
        <span>SMKN 4</span>
    </div>

    <nav>
        <a href="/dashboard"
           class="<?php echo e($page == 'dashboard' ? 'active' : ''); ?>">
            DASHBOARD
        </a>

        <a href="/guru"
           class="<?php echo e($page == 'guru' ? 'active' : ''); ?>">
            DATA GURU
        </a>

        <a href="/profil"
           class="<?php echo e($page == 'profil' ? 'active' : ''); ?>">
            PROFIL
        </a>
    </nav>

</header>

<main>

    
    <?php if($page == 'dashboard'): ?>

        <div class="dashboard-box">

            <div class="dashboard-content">

                <h3>TENTANG JURUSAN PPLG (Pengembangan Perangkat Lunak dan Gim)</h3>

                <p>
                    Pengembangan Perangkat Lunak dan Gim (PPLG)
                    merupakan jurusan yang mempelajari tentang
                    pembuatan perangkat lunak, pengembangan aplikasi,
                    website, serta teknologi informasi. Jurusan ini
                    mengajarkan siswa tentang pemrograman, desain,
                    dan pengembangan sistem komputer.
                </p>

                <p>
                    Siswa dibekali kemampuan logika pemrograman,
                    desain antarmuka pengguna (UI/UX), serta
                    keterampilan membuat berbagai perangkat lunak
                    dan aplikasi sesuai kebutuhan.
                </p>

                <br>

                <h3>INFORMASI TENTANG LABORATORIUM</h3>

                <p>
                    Laboratorium Pengembangan Gim dan Multimedia
                    merupakan tempat yang digunakan siswa untuk
                    belajar praktik pemrograman, desain, dan
                    pengembangan aplikasi.
                </p>

                <p>
                    Laboratorium Pengembangan Gim dan Multimedia
                    dilengkapi dengan fasilitas komputer yang
                    mendukung kegiatan pembelajaran praktik.
                </p>

            </div>

        </div>

    
    <?php elseif($page == 'guru'): ?>

        <h3 class="judul">DATA GURU</h3>

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>id_guru</th>
                        <th>nip</th>
                        <th>nama_guru</th>
                        <th>id_mapel</th>
                        <th>jenis_kelamin</th>
                        <th>alamat</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>196901201990031001</td>
                        <td>Nama Guru 1</td>
                        <td>Laravel</td>
                        <td>Laki-laki</td>
                        <td>Jl. Perintis</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>197002201991032002</td>
                        <td>Nama Guru 2</td>
                        <td>HTML</td>
                        <td>Perempuan</td>
                        <td>Jl. Cibeureum</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>198003151998032003</td>
                        <td>Nama Guru 3</td>
                        <td>PHP</td>
                        <td>Perempuan</td>
                        <td>Jl. Gunung Cupu</td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>198501101999031004</td>
                        <td>Nama Guru 4</td>
                        <td>Basis Data</td>
                        <td>Laki-laki</td>
                        <td>Jl. Dadaha</td>
                    </tr>
                </tbody>

            </table>

        </div>

    
    <?php elseif($page == 'profil'): ?>

        <div class="profile-box">

            <img src="<?php echo e(asset('images/syifa.jpeg')); ?>"
                 alt="Foto Profil">

            <div class="profile-info">

                <p>NAMA : SYIFA SASQIYYA</p>

                <p>KELAS : XI PPLG 4</p>

                <p>NIS : 252610320</p>

                <p>SEKOLAH : SMKN 4 TASIKMALAYA</p>

            </div>

        </div>

    <?php endif; ?>

</main>

</body>
</html>

<?php /**PATH C:\Users\Admin\projek-syifa-Laravel13\resources\views/pages/index.blade.php ENDPATH**/ ?>