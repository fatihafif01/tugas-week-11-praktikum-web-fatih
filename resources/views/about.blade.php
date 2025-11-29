@extends('layouts.app')

@section('title', 'About - Portfolio Saya')

@section('styles')
<style>
    .about-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .about-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .about-header h1 {
        font-size: 2.5rem;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .profile-section {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 3rem;
        margin-bottom: 3rem;
        align-items: center;
    }

    .profile-image {
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 6rem;
        color: white;
        margin: 0 auto;
    }

    .profile-info h2 {
        color: #333;
        margin-bottom: 1rem;
    }

    .profile-info p {
        color: #666;
        line-height: 1.8;
        margin-bottom: 1rem;
    }

    .skills-section {
        margin-top: 3rem;
    }

    .skills-section h2 {
        text-align: center;
        color: #667eea;
        margin-bottom: 2rem;
    }

    .skills-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }

    .skill-card {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .skill-card h3 {
        color: #667eea;
        margin-bottom: 0.5rem;
    }

    .skill-bar {
        background: #e0e0e0;
        height: 10px;
        border-radius: 5px;
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .skill-progress {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100%;
        border-radius: 5px;
        transition: width 1s ease;
    }

    @media (max-width: 768px) {
        .profile-section {
            grid-template-columns: 1fr;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div class="about-container">
    <div class="about-header">
        <h1>Tentang Saya</h1>
        <p>Mari berkenalan lebih dekat</p>
    </div>

    <div class="profile-section">
        <div class="profile-image">
            👨‍💻
        </div>
        <div class="profile-info">
            <h2>Halo, Saya Fatih Afifurrahman</h2>
            <p>
                Saya adalah seorang mahasiswa yang passionate dalam menciptakan 
                pengalaman digital yang luar biasa.
            </p>
            <p>
                Saya percaya bahwa kode yang baik bukan hanya tentang functionality, 
                tetapi juga tentang keindahan, efisiensi, dan maintainability. 
                Setiap project adalah kesempatan untuk belajar dan berkembang.
            </p>
            <p>
                Di waktu luang, saya senang mengekslpor berbagai hal baru. seperti belajar next.js dan lainnya
            </p>
        </div>
    </div>

    <div class="skills-section">
        <h2>Keahlian Saya</h2>
        <div class="skills-grid">
            <div class="skill-card">
                <h3>React</h3>
                <div class="skill-bar">
                    <div class="skill-progress" style="width: 90%"></div>
                </div>
            </div>
            <div class="skill-card">
                <h3>PHP</h3>
                <div class="skill-bar">
                    <div class="skill-progress" style="width: 85%"></div>
                </div>
            </div>
            <div class="skill-card">
                <h3>JavaScript</h3>
                <div class="skill-bar">
                    <div class="skill-progress" style="width: 80%"></div>
                </div>
            </div>
            <div class="skill-card">
                <h3>express js</h3>
                <div class="skill-bar">
                    <div class="skill-progress" style="width: 85%"></div>
                </div>
            </div>
            <div class="skill-card">
                <h3>Next js</h3>
                <div class="skill-bar">
                    <div class="skill-progress" style="width: 95%"></div>
                </div>
            </div>
            <div class="skill-card">
                <h3>Git</h3>
                <div class="skill-bar">
                    <div class="skill-progress" style="width: 80%"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection