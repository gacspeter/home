@extends('layouts.app')

@section('title', 'Bejelentkezés')

@section('content')
    <main style="display: grid; min-height: 68vh; align-items: center; gap: 48px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr))">
        <section style="max-width: 560px">
            <p style="color: #047857; font-size: 12px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase">Saját alkalmazások · egy helyen</p>
            <h1>Egy hely a kis ötleteidnek.</h1>
            <p style="max-width: 440px; font-size: 18px">Lépj be a saját műhelyedbe, ahol a kisebb alkalmazásaid és eszközeid otthonra találnak.</p>
        </section>
        <section style="width: 100%; max-width: 440px; justify-self: center; border: 1px solid #e2e8f0; border-radius: 24px; background: white; padding: clamp(24px, 5vw, 40px); box-shadow: 0 20px 70px -35px rgba(15, 23, 42, .3)">
            <h2 style="margin-bottom: 8px; font-size: 24px">Üdv újra!</h2>
            <p style="font-size: 14px">Jelentkezz be a folytatáshoz.</p>
            <form method="post" action="/login" style="display: grid; gap: 20px; margin-top: 28px">
                @csrf
                <div>
                    <label for="username">Felhasználónév</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" maxlength="64" required autofocus>
                    @error('username') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password">Jelszó</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <button class="primary" type="submit">Bejelentkezés</button>
            </form>
            <p class="muted" style="margin: 24px 0 0; border-top: 1px solid #f1f5f9; padding-top: 18px; font-size: 12px">Személyes használatra készült, zárt felület.</p>
        </section>
    </main>
@endsection
