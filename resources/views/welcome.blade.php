@extends('layout')

@section('content')
<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background-color: #f5f3ef;
    }

    .hero {
        display: flex;
        flex-wrap: wrap;
        height: 100vh;
    }

    /* Bagian kiri */
    .hero-text {
        background-color: #2f6e63;
        color: white;
        flex: 1;
        min-width: 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        padding: 80px;
    }

    .hero-text h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .hero-text p {
        font-size: 1.2rem;
        color: #d8e3dd;
        max-width: 420px;
        line-height: 1.6;
        margin-bottom: 30px;
    }

    .hero-text a.button {
        background-color: #ffffff;
        color: #2f6e63;
        text-decoration: none;
        padding: 14px 30px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .hero-text a.button:hover {
        background-color: #e6f3ef;
        transform: scale(1.05);
    }

    /* Bagian kanan */
    .hero-image {
        flex: 1;
        background-color: #f5f3ef;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        min-width: 300px;
    }

    .mockup {
        position: relative;
        width: 80%;
        max-width: 600px;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }

    .mockup-header {
        background-color: #2f6e63;
        height: 40px;
        display: flex;
        align-items: center;
        padding: 0 15px;
    }

    .mockup-header span {
        width: 10px;
        height: 10px;
        background: #fff;
        opacity: 0.8;
        border-radius: 50%;
        margin-right: 8px;
    }

    .mockup img {
        width: 100%;
        height: auto;
        display: block;
    }

    footer {
        position: absolute;
        bottom: 20px;
        width: 100%;
        text-align: center;
        color: #777;
        font-size: 0.9rem;
    }

    @media (max-width: 900px) {
        .hero {
            flex-direction: column;
            height: auto;
        }

        .hero-text {
            align-items: center;
            text-align: center;
            padding: 40px;
        }

        .hero-text h1 {
            font-size: 2.2rem;
        }

        .hero-text p {
            font-size: 1rem;
        }
    }
</style>

<div class="hero">
    <!-- Kiri -->
    <div class="hero-text">
        <h1>📸 Photobox Self-Service</h1>
        <p>Ambil foto seru, pilih frame keren, dan cetak langsung di tempat.
           Rasakan pengalaman photobox digital yang cepat dan menyenangkan!</p>
        <a href="{{ url('/capture') }}" class="button">Mulai Photobox</a>
    </div>

    <!-- Kanan -->
    <div class="hero-image">
        <div class="mockup">
            <div class="mockup-header">
                <span></span><span></span><span></span>
            </div>
            <img src="https://cdn.pixabay.com/photo/2016/11/29/05/08/adult-1867485_960_720.jpg" alt="Photobox Preview">
        </div>
        <footer>&copy; {{ date('Y') }} Photobox Project — Laravel x Ihsan Fadillah</footer>
    </div>
</div>
@endsection
