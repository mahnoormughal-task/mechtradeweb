<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MechTrade | Authentication</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --auth-font-size-base: clamp(0.9rem, 0.8rem + 0.5vw, 1.1rem);
            --auth-font-size-h1: clamp(2rem, 1.5rem + 3vw, 4rem);
            --auth-font-size-h2: clamp(1.5rem, 1.2rem + 1vw, 2.2rem);
        }

        body {
            background-color: #0a0a0a;
            /* Suitable deep theme background */
            background-image:
                radial-gradient(at 0% 0%, rgba(255, 107, 0, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(255, 107, 0, 0.05) 0px, transparent 50%);
            overflow: hidden;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            font-size: var(--auth-font-size-base);
        }

        .auth-split-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
            background: rgba(0, 0, 0, 0.3);
            /* Subtle overlay for cohesion */
        }

        /* Left Side: Industrial Animation */
        .auth-visual-side {
            flex: 1.2;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            /* Removed dividing border for "all together" feel */
        }

        .visual-accent {
            position: absolute;
            width: clamp(200px, 40vw, 500px);
            height: clamp(200px, 40vw, 500px);
            background: var(--primary-color);
            filter: blur(180px);
            opacity: 0.08;
            animation: pulse-glow 10s infinite alternate;
        }

        @keyframes pulse-glow {
            0% {
                transform: scale(1);
                opacity: 0.04;
            }

            100% {
                transform: scale(1.3);
                opacity: 0.1;
            }
        }

        /* Gear Animation */
        .gear-container {
            position: relative;
            z-index: 2;
            opacity: 0.3;
            transform: scale(clamp(0.5, 0.2 + 0.5vw, 1));
        }

        .gear {
            color: rgba(255, 133, 51, 0.15);
            font-size: clamp(10rem, 20vw, 18rem);
            animation: rotateGear 25s linear infinite;
        }

        .gear-small {
            position: absolute;
            top: -15%;
            right: -15%;
            color: rgba(255, 133, 51, 0.08);
            font-size: clamp(5rem, 10vw, 10rem);
            animation: rotateGearRev 18s linear infinite;
        }

        @keyframes rotateGear {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes rotateGearRev {
            from {
                transform: rotate(360deg);
            }

            to {
                transform: rotate(0deg);
            }
        }

        .industrial-grid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(255, 133, 51, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 133, 51, 0.02) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* Right Side: Form Container */
        .auth-form-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: clamp(1.5rem, 6vw, 4rem);
            /* Reduced padding for more compact feel */
            z-index: 10;
            overflow-y: auto;
            min-height: 100vh;
        }

        .auth-logo-float {
            position: absolute;
            top: clamp(1.5rem, 3vh, 3rem);
            right: clamp(1.5rem, 3vw, 3rem);
            z-index: 100;
        }

        .auth-responsive-row {
            display: flex;
            gap: 1.5rem;
            width: 100%;
        }

        .auth-responsive-row>.auth-form-group {
            flex: 1;
        }

        .auth-card-glass {
            width: 100%;
            max-width: 480px;
            margin: auto;
            background: #151515;
            /* Normalized solid background */
            border: 1px solid rgba(255, 255, 255, 0.08);
            /* Stable metallic border */
            border-radius: 16px;
            padding: clamp(1.2rem, 2.5vw, 2.5rem);
            /* Slightly reduced internal padding */
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            backdrop-filter: none;
            /* Removed heavy blur for a "normal" look */
        }

        /* Form Styling Refinements */
        .auth-header h2 {
            font-size: var(--auth-font-size-h2);
            margin-bottom: 0.5rem;
        }

        .auth-header p {
            font-size: 0.95rem;
            opacity: 0.7;
        }

        .auth-form-group {
            margin-bottom: 1.25rem;
            /* Reduced from 1.5rem for compactness */
        }

        .auth-form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.6);
        }

        .auth-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .auth-input-wrapper i {
            position: absolute;
            left: 1rem;
            color: var(--primary-color);
            opacity: 0.7;
            font-size: 1.1rem;
        }

        .auth-input-wrapper input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .auth-input-wrapper input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: rgba(255, 133, 51, 0.05);
            box-shadow: 0 0 20px rgba(255, 133, 51, 0.1);
        }

        .toggle-password {
            position: absolute !important;
            right: 1rem;
            left: auto !important;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .toggle-password:hover {
            opacity: 1;
        }

        @media (max-width: 1200px) {
            .auth-visual-side {
                flex: 1;
            }
        }

        @media (max-width: 992px) {
            .auth-visual-side {
                display: none;
            }

            .auth-form-side {
                flex: 1;
                background: radial-gradient(circle at center, #1a1a1a 0%, #050505 100%);
            }

            body {
                overflow-y: auto;
            }

            .auth-split-wrapper {
                height: auto;
                min-height: 100vh;
            }
        }

        @media (max-width: 576px) {
            .auth-form-side {
                padding: 1.5rem;
            }

            .auth-card-glass {
                padding: 1.5rem;
                background: transparent;
                border: none;
                backdrop-filter: none;
            }

            .auth-logo-float {
                position: relative;
                top: 0;
                right: 0;
                margin-bottom: 2rem;
            }

            .auth-responsive-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>
    <div class="auth-split-wrapper">
        <!-- Visual Side -->
        <div class="auth-visual-side">
            <div class="industrial-grid"></div>
            <div class="visual-accent"></div>
            <div class="gear-container">
                <i class="fas fa-cog gear"></i>
                <i class="fas fa-cog gear-small"></i>
            </div>

            <div style="position: absolute; bottom: clamp(2rem, 5vh, 4rem); left: clamp(2rem, 5vw, 4rem); z-index: 5;">
                <h1
                    style="color: white; font-weight: 800; font-size: var(--auth-font-size-h1); margin: 0; text-transform: uppercase; letter-spacing: -2px; line-height: 0.9;">
                    INDUSTRIAL <br><span style="color: var(--primary-color);">PRECISION</span></h1>
                <p
                    style="color: rgba(255,255,255,0.4); letter-spacing: clamp(2px, 0.5vw, 4px); font-size: clamp(0.7rem, 0.8rem, 0.9rem); margin-top: 15px;">
                    SECURE ACCESS HUB // GRID 01</p>
            </div>
        </div>

        <!-- Form Side -->
        <div class="auth-form-side">
            <div class="auth-logo-float">
                <a href="{{ route('home') }}" style="text-decoration:none;">
                    <div class="logo">MECH<span style="color:white;">TRADE</span></div>
                </a>
            </div>
            @yield('content')
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>

</html>