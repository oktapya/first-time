<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Oktapia Nurpadilah — Profil Pribadi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e0f7fa 0%, #f3e5f5 50%, #fff3e0 100%);
      color: #333;
      min-height: 100vh;
      padding: 0;
      line-height: 1.7;
    }

    .hero {
      background: url('https://images.unsplash.com/photo-1509228627152-72ae86a9a5b0?auto=format&fit=crop&w=1920') no-repeat center center/cover;
      height: 300px;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      margin-bottom: 50px;
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 121, 107, 0.7);
    }

    .hero-content {
      position: relative;
      z-index: 1;
      padding: 0 20px;
    }

    .hero h1 {
      font-size: 2.5em;
      font-weight: 800;
      margin-bottom: 10px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .hero p {
      font-size: 1.2em;
      max-width: 700px;
      margin: 0 auto;
    }

    .profile-section {
      background: white;
      border-radius: 24px;
      padding: 40px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
      margin: -80px auto 50px;
      max-width: 900px;
      position: relative;
      border: 1px solid #e0e0e0;
    }

    .profile-img {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      border: 5px solid #7e97be;
      margin: 0 auto 25px;
      display: block;
      box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
    }

    .section-title {
      color: #00796b;
      font-size: 1.5em;
      font-weight: 700;
      margin: 40px 0 25px;
      padding-bottom: 10px;
      border-bottom: 3px solid #b2dfdb;
      display: inline-block;
    }

    .gallery-item {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      margin-bottom: 25px;
      transition: transform 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .gallery-item:hover {
      transform: translateY(-5px);
    }

    .gallery-item img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .gallery-caption {
      background: #f8f9fa;
      padding: 20px;
      text-align: center;
      font-size: 0.95em;
      color: #555;
      flex-grow: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .contact-bubble {
      background: #e0f7fa;
      padding: 25px;
      border-radius: 20px;
      text-align: center;
      margin: 40px auto;
      max-width: 600px;
      box-shadow: 0 4px 15px rgba(0, 188, 212, 0.15);
    }

    .contact-bubble p {
      margin-bottom: 20px;
      font-size: 1.1em;
    }

    .contact-links a {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin: 0 12px;
      padding: 10px 20px;
      border-radius: 50px;
      background: white;
      color: #00796b;
      text-decoration: none;
      font-weight: 600;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }

    .contact-links a:hover {
      background: #00bcd4;
      color: white;
      transform: translateY(-3px);
    }

    footer {
      text-align: center;
      padding: 30px;
      color: #777;
      font-size: 0.9em;
      background: #fafafa;
      margin-top: 50px;
      border-top: 1px solid #eee;
    }

    @media (max-width: 768px) {
      .profile-section {
        padding: 30px 20px;
        margin: -60px 20px 40px;
      }
      .hero h1 {
        font-size: 2em;
      }
    }
  </style>
</head>
<body>

  
  <div class="hero">
    <div class="hero-content">
      <h1>annyeongg, ini okta</h1>
      <p>Menikmati proses belajar, selangkah demi selangkah tanpa buru-buru, tapi tanpa berhenti</p>
    </div>
  </div>

  
  <div class="container">
    <div class="profile-section">
      <img src="{{ asset('image/profile2.jpg') }}" alt="Foto Diri" class="profile-img">
      <h2 class="text-center mb-3">Oktapia Nurpadilah</h2>
      <p class="text-center text-muted mb-4">Pelajar SMK Bina Putra Mandiri — Jurusan Rekayasa Perangkat Lunak</p>

      <div class="bio text-center mb-5 p-4 bg-light rounded-4">
        <p class="mb-0">
          saya adalah pelajar jurusan rekayasa perangkat lunak. selain mempelajari dasar-dasar pemrograman di sekolah, 
          saya juga memiliki ketertarikan pada kegiatan kreatif. saya lebih senang belajar dengan cara 
          santai namun tetap berusaha untuk terus mengembangkan diri melalui pengalaman baru. bagi saya, keseimbangan antara 
          belajar dan hobi sangat penting agar tetap semangat dalam menjalani aktivitas sehari-hari.
        </p>
      </div>

      
      <h3 class="section-title">Biodata Diri</h3>
      <div class="row justify-content-center">
        <div class="col-md-8">
          <table class="table table-bordered table-striped bg-white rounded-3 shadow-sm">
            <tbody>
              <tr>
                <th scope="row" class="bg-light">Nama Lengkap</th>
                <td>Oktapia Nurpadilah</td>
              </tr>
              <tr>
                <th scope="row" class="bg-light">Tempat, Tanggal Lahir</th>
                <td>Bogor, 8 Oktober 2008</td>
              </tr>
              
              <tr>
                <th scope="row" class="bg-light">Alamat</th>
                <td>Kp. sukamanah 2</td>
              </tr>
              <tr>
                <th scope="row" class="bg-light">Sekolah</th>
                <td>SMK Bina Putra Mandiri</td>
              </tr>
              <tr>
                <th scope="row" class="bg-light">Jurusan</th>
                <td>Rekayasa Perangkat Lunak (RPL)</td>
              </tr>
              <tr>
                <th scope="row" class="bg-light">Cita-cita</th>
                <td>cita-cita atau impian saya adalah masuk ke dunia kesehatan, seperti menjadi dokter, farmasi atau perawat </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      
      <h3 class="section-title">Kegiatan Saya</h3>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="gallery-item card">
            <img src="{{ ('image/kegiatan1.jpg') }}" class="card-img-top" alt="Hadroh">
            <div class="gallery-caption card-body">
              kegiatan ini adalah penampilan hadroh dalam rangka acara pelepasan siswa kelas 12. 
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="gallery-item card">
            <img src="{{ ('image/kegiatan 2.jpg') }}" class="card-img-top" alt="Paskibra">
            <div class="gallery-caption card-body">
              ini adalah kegiatan ekstrakurikuler paskibra yang saya ikuti di sekolah. 
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="gallery-item card">
            <img src="{{ ('image/kegiatan 3.jpg') }}" class="card-img-top" alt="Hadroh">
            <div class="gallery-caption card-body">
              pada peringatan maulid nabi, saya ikut serta dalam penampilan hadroh. 
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="gallery-item card">
            <img src="{{ ('image/kegiatan9.jpg') }}" class="card-img-top" alt="Jogging Sore">
            <div class="gallery-caption card-body">
              kegiatan ini adalah jogging sore. melalui kegiatan ini, saya bisa menjaga kesehatan, melatih kebugaran tubuh, serta menambah semangat untuk tetap aktif dalam keseharian.
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="gallery-item card">
            <img src="{{ ('image/kegiatan8.jpg') }}" class="card-img-top" alt="Hadroh">
            <div class="gallery-caption card-body">
              kegiatan ini adalah saat saya ikut membantu melatih junior paskibra di tingkat SMP
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="gallery-item card">
            <img src="{{ ('image/kegiatan 5.jpg') }}" class="card-img-top" alt="Gerak jalan">
            <div class="gallery-caption card-body">
              kegiatan ini adalah lomba gerak jalan yang saya ikuti bersama teman-teman.
            </div>
          </div>
        </div>
      </div>

      
      <div class="contact-bubble">
        <p>yukss ngobrolll</p>
        <div class="contact-links">
          <a href="https://wa.me/qr/TWJCRFFLCY77A1">
            <i class="bi bi-whatsapp"></i> contact-me
          </a>
          <a href="https://www.instagram.com/_.hrtxz?igsh=YzFrdWUxeGZqYnVw" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-instagram"></i> @_.hrtxz
          </a>
        </div>
      </div>

    </div>
  </div>

  <footer>
    <p>© 2025 Oktapia Nurpadilah</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>