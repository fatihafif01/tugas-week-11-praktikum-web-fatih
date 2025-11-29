@extends('layouts.app')

@section('title', 'Home - Portfolio Saya')

@section('styles')
<style>
    .hero {
        text-align: center;
        padding: 4rem 0;
    }

    .hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero p {
        font-size: 1.3rem;
        color: #666;
        margin-bottom: 2rem;
    }

    .cta-button {
        display: inline-block;
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: transform 0.3s;
        font-weight: bold;
    }

    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 4rem;
    }

    .feature-card {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s;
    }

    .feature-card:hover {
        transform: translateY(-10px);
    }

    .feature-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .feature-card h3 {
        margin-bottom: 1rem;
        color: #667eea;
    }
</style>
@endsection

@section('content')
<div class="hero">
    <h1>Selamat Datang di web Portfolio Saya</h1>
    <p>Web Developer | Designer | Problem Solver</p>
    <a href="{{ route('contact') }}" class="cta-button">Hubungi Saya</a>
</div>

<div class="features">
    <div class="feature-card">
        <div class="feature-icon">💻</div>
        <h3>Web Development</h3>
        <p>Membangun website modern dan responsif dengan teknologi terkini seperti Laravel, React, dan Vue.js</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">🎨</div>
        <h3>UI/UX Design</h3>
        <p>Merancang antarmuka yang indah dan user-friendly untuk pengalaman pengguna yang optimal</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">📱</div>
        <h3>Responsive Design</h3>
        <p>Website yang sempurna di semua perangkat, dari desktop hingga smartphone</p>
    </div>
</div>
@endsection