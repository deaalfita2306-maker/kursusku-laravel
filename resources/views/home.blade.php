@extends('layouts.app')

@section('title', 'Beranda - ' . ($siteName ?? 'KursusKu'))

@section('content')
    <section class="landing-hero" aria-labelledby="landing-title">
        <div class="container">
            <div class="landing-hero-head">
                <h1 id="landing-title">Belajar lebih terarah.<br><span>Melangkah lebih percaya diri.</span></h1>
                <div class="landing-hero-summary">
                    <p>Temukan kursus dengan materi praktis dan alur belajar yang jelas. Pilih program yang sesuai, lalu mulai dari langkah pertama.</p>
                    <div class="landing-hero-actions">
                        <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">Daftar Sekarang</a>
                    <a href="{{ route('courses.index') }}" class="landing-text-link">Lihat semua kursus <svg aria-hidden="true" viewBox="0 0 20 20"><path d="M5 15 15 5M6 5h9v9" /></svg></a>
                    </div>
                </div>
            </div>

            <div class="landing-showcase">
                <img src="{{ asset('images/hero-kursus.jpg') }}" alt="Peserta mengikuti pembelajaran di kelas" class="landing-showcase-image">
                <div class="landing-showcase-caption">
                    <span class="landing-caption-label">KursusKu · Ruang untuk berkembang</span>
                    <p>Bangun keterampilan yang ingin kamu bawa ke langkah berikutnya.</p>
                    <a href="#katalog">Jelajahi katalog <svg aria-hidden="true" viewBox="0 0 20 20"><path d="M3 10h13m-5-5 5 5-5 5" /></svg></a>
                </div>
            </div>

            <div class="landing-stats" aria-label="Ringkasan KursusKu">
                <div><strong>{{ $stats['totalCourses'] ?? 0 }}</strong><span>Program kursus</span></div>
                <div><strong>{{ $stats['openCourses'] ?? 0 }}</strong><span>Kursus terbuka</span></div>
                <div><strong>{{ $stats['totalParticipants'] ?? 0 }}</strong><span>Peserta belajar</span></div>
                <div><strong>{{ $stats['totalEnrollments'] ?? 0 }}</strong><span>Pendaftaran</span></div>
            </div>
        </div>
    </section>

    <section id="keunggulan" class="landing-benefits section-padding">
        <div class="container">
            <div class="landing-section-heading">
                <h2>Belajar dengan cara yang terasa jelas.</h2>
                <p>Setiap program membantu kamu bergerak dari rasa ingin tahu menuju keterampilan yang bisa dipraktikkan.</p>
            </div>
            <div class="benefit-columns">
                <article class="benefit-item">
                    <h3>Kursus terarah</h3>
                    <p>Kurikulum berjenjang dari tingkat dasar hingga mahir, disusun agar proses belajar terasa runtut.</p>
                </article>
                <article class="benefit-item">
                    <h3>Materi praktis</h3>
                    <p>Pelajari konsep melalui studi kasus dan latihan yang dekat dengan kebutuhan kerja.</p>
                </article>
                <article class="benefit-item">
                    <h3>Fleksibel untukmu</h3>
                    <p>Pilih program dan jadwal yang sesuai dengan tujuan serta ritme belajarmu.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="katalog" class="landing-catalog section-padding">
        <div class="container">
            <div class="landing-section-heading landing-section-heading--catalog">
                <div>
                    <h2>Pilih keterampilan berikutnya.</h2>
                    <p>Jelajahi program yang tersedia dan temukan topik yang ingin kamu dalami.</p>
                </div>
                <a href="{{ route('courses.index') }}" class="landing-text-link">Semua kursus <svg aria-hidden="true" viewBox="0 0 20 20"><path d="M5 15 15 5M6 5h9v9" /></svg></a>
            </div>

            <div class="course-list">
                @foreach ($featured as $course)
                    <article class="course-row">
                        <span class="course-row-code">{{ $course['code'] }}</span>
                        <div class="course-row-copy">
                            <h3>{{ $course['name'] }}</h3>
                            <p>{{ $course['description'] }}</p>
                        </div>
                        <a href="{{ route('pendaftaran.create') }}" class="course-row-link" aria-label="Daftar untuk kursus {{ $course['name'] }}">Daftar <svg aria-hidden="true" viewBox="0 0 20 20"><path d="M5 15 15 5M6 5h9v9" /></svg></a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="alur" class="landing-path section-padding">
        <div class="container">
            <div class="landing-section-heading">
                <h2>Mulai dari satu langkah kecil.</h2>
                <p>Pendaftaran dibuat sederhana supaya kamu bisa fokus menentukan tujuan belajar.</p>
            </div>
            <ol class="learning-path">
                <li><span>1</span><div><h3>Pilih kursus</h3><p>Tentukan program yang paling dekat dengan minatmu.</p></div></li>
                <li><span>2</span><div><h3>Kenali program</h3><p>Lihat materi, jadwal, dan informasi kelas yang tersedia.</p></div></li>
                <li><span>3</span><div><h3>Daftarkan diri</h3><p>Isi data pendaftaran untuk mengamankan tempat di kelas.</p></div></li>
                <li><span>4</span><div><h3>Mulai belajar</h3><p>Ikuti program dan kembangkan keterampilanmu selangkah demi selangkah.</p></div></li>
            </ol>
        </div>
    </section>

    <section id="kontak" class="landing-contact">
        <div class="container landing-contact-inner">
            <div>
                <h2>Masih mencari program yang tepat?</h2>
                <p>Hubungi tim KursusKu untuk bertanya tentang pilihan kursus dan jadwal kelas.</p>
            </div>
            <div class="landing-contact-details">
                <a href="mailto:info@kursusku.test">info@kursusku.test</a>
                <a href="tel:+6281234567890">+62 812-3456-7890</a>
            </div>
        </div>
    </section>
@endsection
