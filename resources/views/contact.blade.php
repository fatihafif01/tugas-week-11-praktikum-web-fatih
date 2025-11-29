@extends('layouts.app')

@section('title', 'Contact - Portfolio Saya')

@section('styles')
<style>
    .contact-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .contact-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .contact-header h1 {
        font-size: 2.5rem;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .contact-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
    }

    .contact-info {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .contact-info h2 {
        color: #667eea;
        margin-bottom: 1.5rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .info-icon {
        font-size: 1.5rem;
        margin-right: 1rem;
        width: 40px;
    }

    .contact-form {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 500;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #e0e0e0;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 120px;
    }

    .submit-btn {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        transition: transform 0.3s;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .error-message {
        color: #e74c3c;
        font-size: 0.9rem;
        margin-top: 0.3rem;
    }

    @media (max-width: 768px) {
        .contact-content {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="contact-container">
    <div class="contact-header">
        <h1>Hubungi Saya</h1>
        <p>Punya pertanyaan? Jangan ragu untuk menghubungi saya!</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="contact-content">
        <div class="contact-info">
            <h2>Informasi Kontak</h2>
            
            <div class="info-item">
                <div class="info-icon">📧</div>
                <div>
                    <strong>Email</strong><br>
                    fatih.afifurrahman@gmail.com
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">📱</div>
                <div>
                    <strong>Telepon</strong><br>
                    +62 857-1467-1790
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">📍</div>
                <div>
                    <strong>Lokasi</strong><br>
                    Jakarta, Indonesia
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">⏰</div>
                <div>
                    <strong>Waktu produktif</strong><br>
                    Senin - Jumat: 09:00 - 17:00
                </div>
            </div>
        </div>

        <div class="contact-form">
            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message">Pesan</label>
                    <textarea id="message" name="message" required>{{ old('message') }}</textarea>
                    @error('message')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection