<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Pages\Dashboard;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Http\Middleware\Authenticate;
use App\Filament\Widgets\admin\GrafikPengajuanChart; 
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;



class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            //->login()

            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => <<<'HTML'
                    <style>
                        /* 1. Setting Background Body (Gambar Latar) */
                        body {
                            /* Pastikan Anda sudah menjalankan: php artisan storage:link */
                            background-image: url('/storage/assets/background.png'); 
                            background-size: cover;
                            background-position: center;
                            background-attachment: fixed;
                            background-repeat: no-repeat;
                        }
    
                        /* 2. Setting Transparansi Container */
                        .fi-sidebar, .fi-main, .fi-topbar {
                            /* Ubah alpha (0.9) untuk mengatur transparansi. 1 = solid, 0 = bening */
                            background-color: rgba(255, 255, 255, 0.85); 
                            backdrop-filter: blur(5px);
                        }
    
                        /* --- 3. KUSTOMISASI WARNA MENU SIDEBAR --- */
                        
                        /* A. Warna Teks & Ikon Menu (Kondisi Normal) */
                        .fi-sidebar-nav .fi-sidebar-item-button {
                            color: #374151; /* Abu-abu gelap */
                            /* color: #000000;  <- Gunakan ini jika ingin Hitam Pekat */
                        }
    
                        /* B. Warna Saat Mouse Hover (Disorot) */
                        .fi-sidebar-nav .fi-sidebar-item-button:hover {
                            background-color: rgba(0, 0, 0, 0.05); /* Latar sedikit gelap */
                            color: #000000; /* Teks jadi hitam */
                        }
    
                        /* C. Warna Menu yang Sedang AKTIF (Halaman yang dibuka) */
                        .fi-sidebar-nav .fi-sidebar-item.fi-active .fi-sidebar-item-button {
                            background-color: rgba(34, 197, 94, 0.2) !important; /* Latar Hijau Muda Transparan */
                            color: #15803d !important; /* Teks Hijau Tua */
                        }
                        
                        /* D. Warna Label Grup (Judul Bagian) */
                        .fi-sidebar-group-label span {
                            color: #4b5563; /* Abu-abu medium */
                            font-weight: bold;
                        }
    
                        /* --- Kustomisasi Mode Gelap (Dark Mode) --- */
                        @media (prefers-color-scheme: dark) {
                            .fi-sidebar, .fi-main, .fi-topbar {
                                background-color: rgba(17, 24, 39, 0.85) !important;
                            }
                            
                            /* Warna menu saat dark mode */
                            .fi-sidebar-nav .fi-sidebar-item-button {
                                color: #e5e7eb; /* Putih terang */
                            }
                            
                            .fi-sidebar-nav .fi-sidebar-item.fi-active .fi-sidebar-item-button {
                                background-color: rgba(34, 197, 94, 0.2) !important;
                                color: #4ade80 !important; /* Hijau terang */
                            }
                        }
                    </style>
                HTML,
            )
            // -------------------------- 
            ->brandLogo(fn () => view('filament.logo')) 
            ->brandLogoHeight('2.5rem')
            ->colors([
                'primary' => Color::Green,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                //GrafikPengajuanChart::class,
                //LatestPengajuanWidget::class,
                //AccountWidget::class,
                //FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
