@extends('layouts.app')

@section('title', 'Kezdőlap')

@section('content')
    <main style="padding-top: 64px">
        <p style="color: #047857; font-size: 12px; font-weight: 700; letter-spacing: .18em; text-transform: uppercase">A saját tered</p>
        <h1 style="margin: 16px 0">Szia, {{ $userName }}!</h1>
        <p style="max-width: 560px">Üdv a műhelyedben. Itt találod majd az összes kisebb alkalmazásodat és eszközödet.</p>
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-top: 48px; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px">
            <h2 style="margin: 0; font-size: 18px">Alkalmazásaim</h2>
            <span class="muted" style="font-size: 13px">1 alkalmazás</span>
        </div>
        <a href="/portfolio" style="display: block; max-width: 440px; margin-top: 24px; border: 1px solid #e2e8f0; border-radius: 18px; background: white; padding: 24px; color: inherit; text-decoration: none">
            <span aria-hidden="true" style="display: grid; width: 48px; height: 48px; place-items: center; border-radius: 12px; background: #ecfdf5; color: #047857; font-size: 22px">↗</span>
            <h3 style="margin: 20px 0 8px; font-size: 18px">Portfólió</h3>
            <p style="margin: 0; font-size: 14px">Befektetések és események áttekintése.</p>
            <span style="display: block; margin-top: 20px; color: #047857; font-size: 14px; font-weight: 700">Megnyitás →</span>
        </a>
    </main>
@endsection
