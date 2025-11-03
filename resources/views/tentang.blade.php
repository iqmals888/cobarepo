@extends('layout')

@section('content')
<style>
    /* 🌿 Styling Khusus Halaman Tentang */
    .about-section {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        color: white;
        padding: 60px 20px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        margin-bottom: 50px;
    }

    .about-section h2 {
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }

    .about-section p {
        font-size: 18px;
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.8;
    }

    .feature-card {
        border-radius: 15px;
        transition: 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        background-color: #fff;
        padding: 30px;
        text-align: center;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .feature-icon {
        font-size: 40px;
        color: #2ecc71;
        margin-bottom: 15px;
    }

    .feature-card h4 {
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
    }

    .feature-card p {
        color: #555;
        font-size: 15px;
    }
</style>

<div class="about-section">
    <h2>🌱 Tentang Website Review Novel</h2>
    <p>
        Website ini dibuat sebagai wadah bagi pecinta literasi untuk berbagi dan membaca ulasan novel 
        secara mudah, cepat, dan interaktif. Dengan sistem CRUD, pengguna dapat menambahkan, memperbarui, 
        serta menghapus review mereka sendiri — menjadikan situs ini komunitas berbagi karya tulis digital.
    </p>
</div>

<div class="row text-center justify-content-center g-4 mb-5">
    <div class="col-md-3">
        <div class="feature-card">
            <div class="feature-icon">📖</div>
            <h4>Membaca Review</h4>
            <p>Temukan beragam ulasan novel dari berbagai genre untuk membantu memilih bacaan terbaik.</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="feature-card">
            <div class="feature-icon">✍️</div>
            <h4>Menulis Review</h4>
            <p>Bagikan pendapat Anda tentang novel yang sudah dibaca dan bantu pembaca lain menemukan inspirasi baru.</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="feature-card">
            <div class="feature-icon">💾</div>
            <h4>CRUD Fitur</h4>
            <p>Tambah, edit, dan hapus review dengan mudah menggunakan sistem CRUD berbasis Laravel 10.</p>
        </div>
    </div>
</div>

<div class="text-center mb-5">
    <h5 class="fw-bold text-secondary">✨ Tujuan Akhir</h5>
    <p class="text-muted" style="max-width: 700px; margin: 0 auto;">
        Membangun ruang digital untuk memperluas wawasan literasi dan mempererat hubungan antar pembaca.  
        Karena setiap cerita pantas untuk dibagikan, dan setiap pembaca punya pandangannya sendiri.
    </p>
</div>
@endsection
