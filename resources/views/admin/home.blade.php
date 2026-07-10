@extends('layouts.admin', ['title' => 'Beranda'])

@section('content')
    <style>
        .welcome-page {
            display: grid;
            place-items: center;
            min-height: 420px;
            border-radius: 18px;
            border: 1px dashed #dbe3ef;
            background:
                radial-gradient(circle at top right, rgba(37, 99, 235, 0.08), transparent 28%),
                linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            text-align: center;
            padding: 32px 24px;
        }

        .welcome-copy h1 {
            margin: 0 0 12px;
            font-size: 34px;
            color: #1f2937;
        }

        .welcome-copy p {
            margin: 0;
            color: #6b7280;
            font-size: 16px;
        }
    </style>

    <section class="welcome-page">
        <div class="welcome-copy">
            <h1>Selamat Datang</h1>
            <p>{{ auth()->user()->name }} sedang masuk ke halaman beranda Dashboard Palangka.</p>
        </div>
    </section>
@endsection
