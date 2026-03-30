<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NEXUS GAMING')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Orbitron:wght@400;600;700;900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        /* ========== GAMING THEME VARIABLES ========== */
        :root {
            --primary-color: #ff0040;
            --primary-dark: #cc0033;
            --primary-light: #ff3366;
            --accent-cyan: #00d4ff;
            --accent-cyan-dark: #00a8cc;
            --bg-darkest: #080808;
            --bg-dark: #0d0d0d;
            --bg-card: #111111;
            --bg-card-hover: #161616;
            --border-dim: #1e1e1e;
            --border-glow: rgba(255, 0, 64, 0.4);
            --text-bright: #ffffff;
            --text-primary: #e8e8e8;
            --text-muted: #888;
            --grid-line: rgba(255, 0, 64, 0.06);
        }

        /* ========== GLOBAL ========== */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-darkest);
            color: var(--text-primary);
            font-family: 'Rajdhani', 'Segoe UI', sans-serif;
            font-size: 15px;
            font-weight: 500;
            background-image:
                linear-gradient(var(--grid-line) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-line) 1px, transparent 1px);
            background-size: 40px 40px;
            min-height: 100vh;
        }

        /* ========== TYPOGRAPHY ========== */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        h1.display-1 {
            font-size: 2.8rem !important;
            font-weight: 900 !important;
            margin-bottom: 1rem !important;
            text-shadow: 0 0 30px rgba(255, 0, 64, 0.6), 0 0 60px rgba(255, 0, 64, 0.3);
            line-height: 1.1 !important;
        }

        h2.display-4 {
            font-size: 2rem !important;
            font-weight: 700 !important;
        }

        h2.display-5 {
            font-size: 1.6rem !important;
            font-weight: 700 !important;
        }

        .lead {
            font-size: 1rem !important;
            font-family: 'Rajdhani', sans-serif;
            color: var(--text-muted);
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* ========== PRIMARY COLOR OVERRIDES ========== */
        .text-primary {
            color: var(--primary-color) !important;
        }

        .border-primary {
            border-color: var(--primary-color) !important;
        }

        /* ========== HERO BANNER ========== */
        .bg-primary {
            background: linear-gradient(135deg, #0d0d0d 0%, #1a0008 50%, #0d0d0d 100%) !important;
            border-bottom: 2px solid var(--primary-color) !important;
            padding: 60px 0 !important;
            position: relative;
            overflow: hidden;
        }

        .bg-primary::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(ellipse at center, rgba(255, 0, 64, 0.12) 0%, transparent 60%);
            pointer-events: none;
        }

        .bg-primary::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary-color), var(--accent-cyan), var(--primary-color), transparent);
            animation: scanline 3s linear infinite;
        }

        @keyframes scanline {
            0% { opacity: 0.5; }
            50% { opacity: 1; }
            100% { opacity: 0.5; }
        }

        /* ========== NAVBAR ========== */
        .navbar {
            padding: 0.6rem 1rem !important;
            background-color: rgba(8, 8, 8, 0.97) !important;
            border-bottom: 1px solid var(--primary-color) !important;
            box-shadow: 0 2px 20px rgba(255, 0, 64, 0.2) !important;
            backdrop-filter: blur(10px);
        }

        .navbar-dark.bg-dark {
            background-color: rgba(8, 8, 8, 0.97) !important;
        }

        .navbar-brand {
            font-family: 'Orbitron', sans-serif !important;
            font-size: 1.3rem !important;
            font-weight: 900 !important;
            color: var(--text-bright) !important;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .navbar-brand i {
            color: var(--primary-color);
        }

        .navbar-brand:hover {
            color: var(--primary-color) !important;
            text-shadow: 0 0 15px rgba(255, 0, 64, 0.7);
        }

        .nav-link {
            font-family: 'Rajdhani', sans-serif !important;
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.1em !important;
            text-transform: uppercase !important;
            padding: 0.5rem 1rem !important;
            color: var(--text-muted) !important;
            transition: all 0.2s ease !important;
            position: relative;
        }

        .navbar-dark .navbar-nav .nav-link {
            color: #aaa !important;
        }

        .navbar-dark .navbar-nav .nav-link:hover,
        .navbar-dark .navbar-nav .nav-link.active {
            color: var(--primary-color) !important;
            text-shadow: 0 0 10px rgba(255, 0, 64, 0.6);
        }

        .navbar-dark .navbar-nav .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 1rem;
            right: 1rem;
            height: 2px;
            background: var(--primary-color);
            box-shadow: 0 0 8px var(--primary-color);
        }

        .navbar-toggler {
            border-color: var(--primary-color) !important;
        }

        /* Cart Icon */
        .cart-icon {
            position: relative;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .cart-count {
            position: absolute;
            top: -5px;
            right: -12px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 2px;
            padding: 1px 5px;
            font-size: 10px;
            min-width: 16px;
            text-align: center;
            font-weight: 700;
            font-family: 'Share Tech Mono', monospace;
            box-shadow: 0 0 8px var(--primary-color);
        }

        /* ========== BUTTONS ========== */
        .btn {
            font-family: 'Rajdhani', sans-serif !important;
            font-size: 0.85rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.1em !important;
            text-transform: uppercase !important;
            padding: 7px 16px !important;
            border-radius: 2px !important;
            transition: all 0.2s ease !important;
        }

        .btn-lg {
            padding: 10px 24px !important;
            font-size: 0.95rem !important;
        }

        .btn-primary {
            background-color: var(--primary-color) !important;
            border: 1px solid var(--primary-color) !important;
            color: #fff !important;
            box-shadow: 0 0 12px rgba(255, 0, 64, 0.4) !important;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
            box-shadow: 0 0 24px rgba(255, 0, 64, 0.7) !important;
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            background-color: transparent !important;
            border: 1px solid var(--primary-color) !important;
            color: var(--primary-color) !important;
        }

        .btn-outline-primary:hover {
            background-color: rgba(255, 0, 64, 0.1) !important;
            color: var(--primary-color) !important;
            box-shadow: 0 0 16px rgba(255, 0, 64, 0.5) !important;
        }

        .btn-light {
            background-color: transparent !important;
            border: 2px solid var(--text-bright) !important;
            color: var(--text-bright) !important;
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.1) !important;
        }

        .btn-light:hover {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #fff !important;
            box-shadow: 0 0 20px rgba(255, 0, 64, 0.6) !important;
        }

        .btn-secondary {
            background-color: #1e1e1e !important;
            border: 1px solid #333 !important;
            color: #666 !important;
        }

        /* ========== CARDS ========== */
        .card {
            background-color: var(--bg-card) !important;
            border: 1px solid var(--border-dim) !important;
            color: var(--text-primary);
            border-radius: 4px !important;
            transition: all 0.3s ease;
        }

        .card:hover {
            border-color: rgba(255, 0, 64, 0.3) !important;
        }

        /* ========== PRODUCT CARDS ========== */
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
            margin-bottom: 20px;
            border-radius: 4px !important;
            border: 1px solid #1a1a1a !important;
            background-color: var(--bg-card) !important;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(255, 0, 64, 0.2), 0 0 0 1px rgba(255, 0, 64, 0.3) !important;
            border-color: rgba(255, 0, 64, 0.4) !important;
        }

        .product-card .card-body {
            padding: 1rem !important;
        }

        .product-card .card-footer {
            padding: 0.75rem 1rem 1rem 1rem !important;
            background-color: #0d0d0d !important;
            border-top: 1px solid #1a1a1a !important;
        }

        .product-card h5 {
            font-family: 'Orbitron', sans-serif !important;
            font-size: 0.85rem !important;
            font-weight: 700 !important;
            margin-bottom: 0.5rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em;
        }

        .product-card .card-title {
            font-family: 'Orbitron', sans-serif !important;
            font-size: 0.85rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em;
        }

        .product-card .text-muted {
            font-size: 0.8rem !important;
            color: var(--text-muted) !important;
            font-family: 'Rajdhani', sans-serif;
        }

        .product-card .h3 {
            font-family: 'Share Tech Mono', monospace !important;
            font-size: 1.2rem !important;
            color: var(--primary-color) !important;
        }

        .product-card .badge {
            font-family: 'Share Tech Mono', monospace !important;
            font-size: 0.65rem !important;
            padding: 4px 8px !important;
            border-radius: 2px !important;
            letter-spacing: 0.05em;
        }

        /* Product Card Image */
        .product-card-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            object-position: center;
            display: block;
            border-radius: 4px 4px 0 0;
            filter: brightness(0.92) contrast(1.05);
            transition: filter 0.3s ease, transform 0.3s ease;
        }

        .product-card:hover .product-card-img {
            filter: brightness(1) contrast(1.1);
            transform: scale(1.02);
        }

        .product-card-img-wrap {
            overflow: hidden;
            border-radius: 4px 4px 0 0;
            position: relative;
        }

        .product-card-img-wrap::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            background: linear-gradient(transparent, rgba(13,13,13,0.7));
            pointer-events: none;
        }

        /* Product Image Placeholder */
        .product-image-placeholder {
            background: linear-gradient(135deg, #0d0d0d 0%, #1a0008 100%);
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px 4px 0 0;
            color: white;
            border-bottom: 1px solid #1e1e1e;
            position: relative;
            overflow: hidden;
        }

        .product-image-placeholder::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image:
                linear-gradient(rgba(255, 0, 64, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 0, 64, 0.04) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .product-image-placeholder i {
            font-size: 3rem;
            color: var(--primary-color);
            filter: drop-shadow(0 0 12px rgba(255, 0, 64, 0.6));
            position: relative;
            z-index: 1;
        }

        .product-image-placeholder p {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.7rem;
            margin-top: 8px;
            color: var(--text-muted);
            position: relative;
            z-index: 1;
        }

        /* ========== BADGE OVERRIDES ========== */
        .badge.bg-success {
            background-color: #00ff88 !important;
            color: #000 !important;
            font-weight: 700;
        }

        .badge.bg-danger {
            background-color: var(--primary-color) !important;
        }

        .badge.bg-warning {
            background-color: #ffaa00 !important;
            color: #000 !important;
        }

        /* ========== MODAL STYLES ========== */
        .modal-content {
            background-color: var(--bg-card);
            color: var(--text-primary);
            border: 1px solid rgba(255, 0, 64, 0.3);
            border-radius: 4px;
            box-shadow: 0 0 40px rgba(255, 0, 64, 0.2);
        }

        .modal-header {
            border-bottom: 1px solid #1e1e1e;
            padding: 1rem;
            background: linear-gradient(90deg, #0d0d0d, #1a0008, #0d0d0d);
        }

        .modal-title {
            font-family: 'Orbitron', sans-serif !important;
            font-size: 1rem !important;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .modal-body {
            background-color: var(--bg-card);
            padding: 1.25rem;
        }

        .modal-footer {
            border-top: 1px solid #1e1e1e;
            padding: 1rem;
            background-color: #0d0d0d;
        }

        .btn-close {
            filter: invert(1) sepia(1) saturate(10) hue-rotate(300deg);
        }

        /* ========== CART MODAL STYLES ========== */
        .cart-item {
            border-bottom: 1px solid #1a1a1a;
            padding: 12px 0;
            margin-bottom: 0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item h6 {
            font-family: 'Orbitron', sans-serif;
            color: var(--text-bright);
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .cart-item .text-muted {
            color: var(--text-muted) !important;
            font-size: 0.75rem;
            font-family: 'Share Tech Mono', monospace;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            background-color: #0d0d0d;
            border: 1px solid #2a2a2a;
            color: var(--text-bright) !important;
            font-weight: 700;
            font-family: 'Share Tech Mono', monospace;
            padding: 4px 8px;
            border-radius: 2px;
        }

        .quantity-input:read-only {
            background-color: #0d0d0d;
            color: var(--text-bright);
        }

        .quantity-btn {
            cursor: pointer;
            padding: 4px 10px;
            border: 1px solid #2a2a2a;
            background-color: #0d0d0d;
            border-radius: 2px;
            transition: all 0.2s;
            font-weight: 700;
            color: var(--primary-color);
        }

        .quantity-btn:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
            box-shadow: 0 0 10px rgba(255, 0, 64, 0.5);
        }

        .btn-remove {
            color: #ff4444;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s;
            display: inline-block;
        }

        .btn-remove:hover {
            color: var(--primary-color);
            transform: scale(1.15);
            filter: drop-shadow(0 0 6px var(--primary-color));
        }

        .cart-total {
            background-color: #0d0d0d;
            padding: 12px 15px;
            border-radius: 2px;
            margin-top: 15px;
            border: 1px solid rgba(255, 0, 64, 0.3);
        }

        .cart-total strong {
            color: var(--text-bright);
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .cart-total h5 {
            font-family: 'Share Tech Mono', monospace;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-color) !important;
            text-shadow: 0 0 10px rgba(255, 0, 64, 0.5);
        }

        .cart-items-list {
            max-height: 400px;
            overflow-y: auto;
        }

        /* Custom scrollbar */
        .cart-items-list::-webkit-scrollbar { width: 4px; }
        .cart-items-list::-webkit-scrollbar-track { background: #0d0d0d; }
        .cart-items-list::-webkit-scrollbar-thumb { background: var(--primary-color); border-radius: 2px; }

        /* ========== NOTIFICATION STYLES ========== */
        .notification-stack {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .notification {
            pointer-events: auto;
            position: relative;
            min-width: 300px;
            max-width: 380px;
            animation: slideInRight 0.25s ease-out;
            border-radius: 2px;
            border: none;
            margin-bottom: 0;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }

        .notification.fade-out {
            animation: slideOutRight 0.25s ease-out forwards;
        }

        .notification-success {
            background: linear-gradient(90deg, #001a0d, #001f0f);
            color: white;
            border-left: 3px solid #00ff88;
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
        }

        .notification-error {
            background: linear-gradient(90deg, #1a0008, #1f000a);
            color: white;
            border-left: 3px solid var(--primary-color);
            box-shadow: 0 0 20px rgba(255, 0, 64, 0.3);
        }

        .notification-info {
            background: linear-gradient(90deg, #00111a, #00141f);
            color: white;
            border-left: 3px solid var(--accent-cyan);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }

        .notification-warning {
            background: linear-gradient(90deg, #1a1100, #1f1400);
            color: white;
            border-left: 3px solid #ffaa00;
            box-shadow: 0 0 20px rgba(255, 170, 0, 0.3);
        }

        .notification-content {
            display: flex;
            align-items: center;
            padding: 12px 16px;
        }

        .notification-icon {
            font-size: 1.2rem;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .notification-message {
            flex: 1;
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.4;
            letter-spacing: 0.03em;
        }

        .notification-close {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            cursor: pointer;
            padding: 3px 7px;
            border-radius: 2px;
            transition: all 0.15s;
            margin-left: 8px;
        }

        .notification-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .notification-progress {
            height: 2px;
            background: rgba(255, 255, 255, 0.15);
            overflow: hidden;
        }

        .notification-progress-bar {
            height: 100%;
            width: 100%;
            background: rgba(255, 255, 255, 0.7);
            animation: progress 3s linear forwards;
        }

        @keyframes progress {
            from { width: 100%; }
            to { width: 0%; }
        }

        /* ========== FORM CONTROLS ========== */
        .form-control,
        .form-select {
            background-color: #0d0d0d !important;
            border: 1px solid #2a2a2a !important;
            color: var(--text-primary) !important;
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.9rem;
            border-radius: 2px !important;
            padding: 8px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0d0d0d !important;
            border-color: var(--primary-color) !important;
            color: var(--text-bright) !important;
            box-shadow: 0 0 0 2px rgba(255, 0, 64, 0.2) !important;
            outline: none;
        }

        .form-control::placeholder {
            color: #444 !important;
        }

        .form-label {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #aaa;
            font-size: 0.8rem;
        }

        /* ========== PAGINATION ========== */
        .pagination .page-link {
            background-color: var(--bg-card);
            border: 1px solid #1e1e1e;
            color: var(--primary-color);
            padding: 6px 12px;
            font-size: 0.85rem;
            font-family: 'Share Tech Mono', monospace;
            border-radius: 2px !important;
            transition: all 0.2s;
        }

        .pagination .page-link:hover {
            background-color: rgba(255, 0, 64, 0.1);
            border-color: var(--primary-color);
            box-shadow: 0 0 10px rgba(255, 0, 64, 0.3);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
            box-shadow: 0 0 12px rgba(255, 0, 64, 0.5);
        }

        .pagination .page-item.disabled .page-link {
            background-color: #0d0d0d;
            border-color: #1a1a1a;
            color: #333;
        }

        /* ========== FOOTER ========== */
        .footer {
            background-color: var(--bg-darkest);
            color: var(--text-muted);
            border-top: 1px solid var(--primary-color);
            padding: 1.5rem 0;
            margin-top: 3rem;
            position: relative;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-color), var(--accent-cyan), var(--primary-color), transparent);
        }

        .footer p {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* ========== FEATURES SECTION ========== */
        .bg-dark {
            background: linear-gradient(135deg, #0a0a0a 0%, #0f0005 50%, #0a0a0a 100%) !important;
            border-top: 1px solid #1a1a1a;
            border-bottom: 1px solid #1a1a1a;
            padding: 2.5rem 0 !important;
        }

        .bg-dark i {
            font-size: 2rem !important;
            filter: drop-shadow(0 0 10px rgba(255, 0, 64, 0.5));
        }

        .bg-dark h3 {
            font-family: 'Orbitron', sans-serif !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
            margin-bottom: 0.5rem !important;
            text-transform: uppercase;
        }

        .bg-dark p {
            font-size: 0.85rem !important;
            color: var(--text-muted) !important;
        }

        /* ========== SECTION DIVIDER ========== */
        .border-bottom.border-primary {
            border-bottom: 2px solid var(--primary-color) !important;
            box-shadow: 0 2px 10px rgba(255, 0, 64, 0.4);
        }

        /* ========== ALERT ========== */
        .alert-info {
            background-color: #001014;
            border: 1px solid var(--accent-cyan);
            color: var(--accent-cyan);
            border-radius: 4px;
        }

        .alert-success {
            background-color: #001a0d;
            border: 1px solid #00ff88;
            color: #00ff88;
            border-radius: 4px;
        }

        /* ========== UTILITY ========== */
        .text-muted {
            color: var(--text-muted) !important;
        }

        .text-warning {
            color: #ffaa00 !important;
        }

        /* Price display */
        .h2.text-primary, .h3.text-primary {
            font-family: 'Share Tech Mono', monospace !important;
            font-size: 1.4rem !important;
            color: var(--primary-color) !important;
            text-shadow: 0 0 12px rgba(255, 0, 64, 0.5);
        }

        span.h3.text-primary.fw-bold {
            font-family: 'Share Tech Mono', monospace !important;
            color: var(--primary-color) !important;
            text-shadow: 0 0 12px rgba(255, 0, 64, 0.4);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .product-image-placeholder { height: 130px; }
            .product-image-placeholder i { font-size: 2rem; }
            h1.display-1 { font-size: 1.8rem !important; }
            .bg-primary { padding: 40px 0 !important; }
            .cart-count { top: -4px; right: -8px; padding: 1px 4px; font-size: 9px; min-width: 14px; }
        }

        @media (max-width: 576px) {
            .product-card .card-body { padding: 0.75rem !important; }
            .btn { font-size: 0.75rem !important; }
        }

        /* ========== CHECKOUT MODAL ========== */
        .checkout-container {
            max-height: 500px;
            overflow-y: auto;
        }

        .checkout-container::-webkit-scrollbar { width: 4px; }
        .checkout-container::-webkit-scrollbar-track { background: #0d0d0d; }
        .checkout-container::-webkit-scrollbar-thumb { background: var(--primary-color); }

        .order-summary-item {
            border-bottom: 1px solid #1a1a1a;
            padding: 12px 0;
        }

        .order-summary-item:last-child { border-bottom: none; }

        .order-total {
            background-color: #0d0d0d;
            padding: 15px;
            border: 1px solid rgba(255, 0, 64, 0.2);
            border-radius: 2px;
            margin-top: 15px;
        }

        .shipping-method {
            padding: 12px 15px;
            border: 1px solid #2a2a2a;
            border-radius: 2px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
            background-color: #0d0d0d;
        }

        .shipping-method:hover {
            border-color: var(--primary-color);
            box-shadow: 0 0 10px rgba(255, 0, 64, 0.2);
        }

        .shipping-method.selected {
            border-color: var(--primary-color);
            background-color: rgba(255, 0, 64, 0.08);
            box-shadow: 0 0 12px rgba(255, 0, 64, 0.25);
        }

        .form-group { margin-bottom: 15px; }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-family: 'Rajdhani', sans-serif;
            color: #aaa;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px 12px;
            background-color: #0d0d0d;
            border: 1px solid #2a2a2a;
            border-radius: 2px;
            color: var(--text-bright);
            font-size: 0.9rem;
            font-family: 'Rajdhani', sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(255, 0, 64, 0.2);
        }

        .form-group input.error,
        .form-group textarea.error {
            border-color: var(--primary-color);
            box-shadow: 0 0 6px rgba(255, 0, 64, 0.4);
        }

        .success-animation i {
            animation: bounceIn 0.5s ease;
            color: #00ff88;
            filter: drop-shadow(0 0 20px rgba(0, 255, 136, 0.6));
        }

        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Spinner color */
        .spinner-border.text-primary {
            color: var(--primary-color) !important;
        }

        /* ========== CONTAINER ========== */
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .py-5 {
            padding-top: 2.5rem !important;
            padding-bottom: 2.5rem !important;
        }

        .mb-5 { margin-bottom: 2rem !important; }
        .mt-5 { margin-top: 2rem !important; }

        /* ========== GLOW DIVIDER ========== */
        .glow-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
            margin: 0 auto;
            box-shadow: 0 0 10px var(--primary-color);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-bolt me-2"></i>NEXUS<span style="color: var(--primary-color);">GAMING</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="fas fa-microchip me-1"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="fas fa-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class="fas fa-headset me-1"></i>Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <div class="cart-icon nav-link" id="cartIcon" style="cursor: pointer;">
                            <i class="fas fa-shopping-cart me-1"></i>Cart
                            <span id="cartCount" class="cart-count">0</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="text-md-center">
                    <p class="text-muted mb-0">&copy; NEXUS GAMING &mdash; All rights reserved by Keroles Ashraf</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-shopping-cart me-2" style="color: var(--primary-color);"></i>Your Cart
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="cartItems">
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-cart fa-2x mb-2" style="color: var(--primary-color); filter: drop-shadow(0 0 8px rgba(255,0,64,0.5));"></i>
                            <p style="color: var(--text-muted); margin-bottom: 0; font-family: 'Rajdhani', sans-serif; text-transform: uppercase; letter-spacing: 0.08em;">Your cart is empty</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="checkoutBtn" onclick="checkout()" disabled>
                        <i class="fas fa-bolt me-1"></i>Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div class="modal fade" id="checkoutModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-bolt me-2" style="color: var(--primary-color);"></i>Complete Order
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="checkoutContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmOrderBtn" onclick="processOrder()">
                        <i class="fas fa-rocket me-1"></i>Confirm Order
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Detail Modal -->
    <div class="modal fade" id="productDetailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-microchip me-2" style="color: var(--primary-color);"></i>Product Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="productDetailContent">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="modalAddToCartBtn" onclick="addCurrentProductToCart()">
                        <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Stack -->
    <div class="notification-stack" id="notificationStack"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    <script>
        // ========== NOTIFICATION SYSTEM ==========
        function showNotification(message, type = 'info') {
            const stack = document.getElementById('notificationStack');
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;

            const icons = {
                success: 'fas fa-check-circle',
                error: 'fas fa-exclamation-circle',
                info: 'fas fa-info-circle',
                warning: 'fas fa-exclamation-triangle'
            };

            notification.innerHTML = `
                <div class="notification-content">
                    <i class="${icons[type] || icons.info} notification-icon"></i>
                    <span class="notification-message">${escapeHtml(message)}</span>
                    <button class="notification-close" onclick="this.closest('.notification').remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="notification-progress">
                    <div class="notification-progress-bar"></div>
                </div>
            `;

            stack.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('fade-out');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.appendChild(document.createTextNode(text));
            return div.innerHTML;
        }

        // ========== CART STATE ==========
        let shoppingCart = JSON.parse(localStorage.getItem('shoppingCart') || '[]');

        function saveCart() {
            localStorage.setItem('shoppingCart', JSON.stringify(shoppingCart));
            updateCartCount();
        }

        function updateCartCount() {
            const total = shoppingCart.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = total;
        }

        updateCartCount();

        document.getElementById('cartIcon').addEventListener('click', function() {
            openCartModal();
        });

        // ========== CART FUNCTIONS ==========
        function renderCart() {
            const cartContainer = $('#cartItems');
            const checkoutBtn = $('#checkoutBtn');

            if (shoppingCart.length === 0) {
                cartContainer.html(`
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-cart fa-2x mb-2" style="color: var(--primary-color); filter: drop-shadow(0 0 8px rgba(255,0,64,0.5));"></i>
                        <p style="color: var(--text-muted); margin-bottom: 0; font-family: 'Rajdhani', sans-serif; text-transform: uppercase; letter-spacing: 0.08em;">Your cart is empty</p>
                    </div>
                `);
                checkoutBtn.prop('disabled', true);
                return;
            }

            let html = '<div class="cart-items-list">';
            let total = 0;

            shoppingCart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;

                html += `
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-5">
                                <h6>${escapeHtml(item.name)}</h6>
                                <small style="color: var(--text-muted); font-family: 'Share Tech Mono', monospace;">$${item.price.toFixed(2)} each</small>
                            </div>
                            <div class="col-4">
                                <div class="d-flex align-items-center gap-1">
                                    <button type="button" class="quantity-btn" onclick="updateCartQuantity(${item.id}, -1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="text" class="form-control form-control-sm quantity-input text-center"
                                           value="${item.quantity}" readonly style="width: 45px;">
                                    <button type="button" class="quantity-btn" onclick="updateCartQuantity(${item.id}, 1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-3 text-end">
                                <strong style="color: var(--primary-color); font-family: 'Share Tech Mono', monospace; text-shadow: 0 0 8px rgba(255,0,64,0.4);">$${itemTotal.toFixed(2)}</strong><br>
                                <i class="fas fa-trash-alt btn-remove mt-1" onclick="removeFromCart(${item.id})"></i>
                            </div>
                        </div>
                    </div>
                `;
            });

            html += `
                <div class="cart-total">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total:</strong>
                        <h5 style="margin-bottom: 0;">$${total.toFixed(2)}</h5>
                    </div>
                </div>
            </div>`;

            cartContainer.html(html);
            checkoutBtn.prop('disabled', false);
        }

        window.addToCart = function(productId, productName, productPrice, maxStock) {
            const existingItem = shoppingCart.find(item => item.id == productId);

            if (existingItem) {
                if (existingItem.quantity < maxStock) {
                    existingItem.quantity++;
                    saveCart();
                    showNotification(`${productName} quantity updated to ${existingItem.quantity}!`, 'success');
                    renderCart();
                } else {
                    showNotification(`Only ${maxStock} units available!`, 'error');
                }
            } else {
                if (maxStock > 0) {
                    shoppingCart.push({
                        id: productId,
                        name: productName,
                        price: parseFloat(productPrice),
                        quantity: 1,
                        maxStock: maxStock
                    });
                    saveCart();
                    showNotification(`${productName} added to cart!`, 'success');
                    renderCart();
                } else {
                    showNotification('Product is out of stock!', 'error');
                }
            }
        };

        window.updateCartQuantity = function(productId, change) {
            const item = shoppingCart.find(item => item.id == productId);
            if (item) {
                const newQuantity = item.quantity + change;
                if (newQuantity > 0 && newQuantity <= item.maxStock) {
                    item.quantity = newQuantity;
                    saveCart();
                    renderCart();
                    showNotification(`${item.name} quantity: ${newQuantity}`, 'info');
                } else if (newQuantity > item.maxStock) {
                    showNotification(`Only ${item.maxStock} units available!`, 'error');
                } else if (newQuantity === 0) {
                    removeFromCart(productId);
                }
            }
        };

        window.removeFromCart = function(productId) {
            const item = shoppingCart.find(item => item.id == productId);
            if (item) {
                shoppingCart = shoppingCart.filter(item => item.id != productId);
                saveCart();
                renderCart();
                showNotification(`${item.name} removed from cart`, 'info');
            }
        };

        window.openCartModal = function() {
            renderCart();
            const modal = new bootstrap.Modal(document.getElementById('cartModal'));
            modal.show();
        };

        // ========== CHECKOUT MODAL FUNCTIONS ==========
        window.showCheckoutModal = function() {
            const total = shoppingCart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            let orderHtml = `
                <div class="checkout-container">
                    <h6 class="mb-3" style="font-family:'Orbitron',sans-serif; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.1em;"><i class="fas fa-receipt me-2" style="color:var(--primary-color);"></i>Order Summary</h6>
                    <div class="order-summary-list">
            `;

            shoppingCart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                orderHtml += `
                    <div class="order-summary-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <strong style="font-family:'Orbitron',sans-serif; font-size:0.75rem; text-transform:uppercase;">${escapeHtml(item.name)}</strong>
                                <br>
                                <small class="text-muted" style="font-family:'Share Tech Mono',monospace;">Qty: ${item.quantity} × $${item.price.toFixed(2)}</small>
                            </div>
                            <div class="text-end">
                                <strong style="font-family:'Share Tech Mono',monospace; color:var(--primary-color);">$${itemTotal.toFixed(2)}</strong>
                            </div>
                        </div>
                    </div>
                `;
            });

            orderHtml += `
                    </div>
                    <div class="order-total">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0" style="font-family:'Orbitron',sans-serif; font-size:0.8rem; text-transform:uppercase;">Subtotal:</h5>
                            <h5 class="mb-0" style="font-family:'Share Tech Mono',monospace;">$${total.toFixed(2)}</h5>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <h5 class="mb-0" style="font-family:'Orbitron',sans-serif; font-size:0.8rem; text-transform:uppercase;">Shipping:</h5>
                            <h5 class="mb-0 shipping-cost-display" style="font-family:'Share Tech Mono',monospace;">$0.00</h5>
                        </div>
                        <hr style="border-color:#2a2a2a; margin:0.5rem 0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0" style="font-family:'Orbitron',sans-serif; font-size:0.9rem; text-transform:uppercase;">Total:</h4>
                            <h4 class="mb-0 final-total" style="font-family:'Share Tech Mono',monospace; color:var(--primary-color); text-shadow:0 0 10px rgba(255,0,64,0.5);">$${total.toFixed(2)}</h4>
                        </div>
                    </div>
                </div>

                <hr style="border-color:#1a1a1a; margin:1.5rem 0;">

                <h6 class="mb-3" style="font-family:'Orbitron',sans-serif; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.1em;"><i class="fas fa-truck me-2" style="color:var(--primary-color);"></i>Shipping Information</h6>
                <form id="checkoutForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" id="fullName" class="form-control" placeholder="Enter your full name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email Address *</label>
                                <input type="email" id="email" class="form-control" placeholder="Enter your email">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone Number *</label>
                                <input type="tel" id="phone" class="form-control" placeholder="Enter your phone number">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Postal Code *</label>
                                <input type="text" id="postalCode" class="form-control" placeholder="Enter postal code">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Shipping Address *</label>
                        <textarea id="address" class="form-control" rows="2" placeholder="Enter your full address"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>City *</label>
                                <input type="text" id="city" class="form-control" placeholder="Enter your city">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>State/Province</label>
                                <input type="text" id="state" class="form-control" placeholder="Enter state (optional)">
                            </div>
                        </div>
                    </div>

                    <h6 class="mb-3 mt-4" style="font-family:'Orbitron',sans-serif; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.1em;"><i class="fas fa-shipping-fast me-2" style="color:var(--primary-color);"></i>Shipping Method</h6>
                    <div class="shipping-options">
                        <div class="shipping-method" data-shipping="standard" data-cost="0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-box me-2" style="color:var(--primary-color);"></i>
                                    <strong style="font-family:'Rajdhani',sans-serif; text-transform:uppercase; font-size:0.9rem;">Standard Shipping</strong>
                                    <br>
                                    <small class="text-muted" style="font-family:'Share Tech Mono',monospace;">3-5 business days</small>
                                </div>
                                <div>
                                    <strong style="color:#00ff88; font-family:'Share Tech Mono',monospace;">FREE</strong>
                                    <i class="fas fa-check-circle ms-2" style="color:#00ff88; display:none;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="shipping-method" data-shipping="express" data-cost="9.99">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-rocket me-2" style="color:var(--primary-color);"></i>
                                    <strong style="font-family:'Rajdhani',sans-serif; text-transform:uppercase; font-size:0.9rem;">Express Shipping</strong>
                                    <br>
                                    <small class="text-muted" style="font-family:'Share Tech Mono',monospace;">1-2 business days</small>
                                </div>
                                <div>
                                    <strong style="font-family:'Share Tech Mono',monospace;">$9.99</strong>
                                    <i class="fas fa-check-circle ms-2" style="color:#00ff88; display:none;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="shipping-method" data-shipping="overnight" data-cost="19.99">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-bolt me-2" style="color:var(--primary-color);"></i>
                                    <strong style="font-family:'Rajdhani',sans-serif; text-transform:uppercase; font-size:0.9rem;">Overnight Shipping</strong>
                                    <br>
                                    <small class="text-muted" style="font-family:'Share Tech Mono',monospace;">Next day delivery</small>
                                </div>
                                <div>
                                    <strong style="font-family:'Share Tech Mono',monospace;">$19.99</strong>
                                    <i class="fas fa-check-circle ms-2" style="color:#00ff88; display:none;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            `;

            $('#checkoutContent').html(orderHtml);

            window.selectedShipping = 'standard';
            window.shippingCost = 0;
            const subtotal = total;

            $('.shipping-method').click(function() {
                $('.shipping-method').removeClass('selected');
                $(this).addClass('selected');
                const shipping = $(this).data('shipping');
                const cost = parseFloat($(this).data('cost'));
                window.selectedShipping = shipping;
                window.shippingCost = cost;
                $('.shipping-cost-display').text('$' + cost.toFixed(2));
                const newTotal = subtotal + cost;
                $('.final-total').text('$' + newTotal.toFixed(2));
                $('.shipping-method i.fa-check-circle').hide();
                $(this).find('i.fa-check-circle').show();
            });

            $('.shipping-method[data-shipping="standard"]').addClass('selected');
            $('.shipping-method[data-shipping="standard"] i.fa-check-circle').show();

            const modal = new bootstrap.Modal(document.getElementById('checkoutModal'));
            modal.show();
        };

        window.validateCheckoutForm = function() {
            let isValid = true;
            let errorMessage = '';
            const fullName = $('#fullName').val().trim();
            const email = $('#email').val().trim();
            const phone = $('#phone').val().trim();
            const address = $('#address').val().trim();
            const city = $('#city').val().trim();
            const postalCode = $('#postalCode').val().trim();
            $('.form-group input, .form-group textarea').removeClass('error');
            if (!fullName) { $('#fullName').addClass('error'); errorMessage += '• Full Name is required\n'; isValid = false; }
            if (!email) { $('#email').addClass('error'); errorMessage += '• Email Address is required\n'; isValid = false; }
            else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { $('#email').addClass('error'); errorMessage += '• Please enter a valid email address\n'; isValid = false; }
            if (!phone) { $('#phone').addClass('error'); errorMessage += '• Phone Number is required\n'; isValid = false; }
            else if (phone.length < 10) { $('#phone').addClass('error'); errorMessage += '• Please enter a valid phone number\n'; isValid = false; }
            if (!address) { $('#address').addClass('error'); errorMessage += '• Shipping Address is required\n'; isValid = false; }
            if (!city) { $('#city').addClass('error'); errorMessage += '• City is required\n'; isValid = false; }
            if (!postalCode) { $('#postalCode').addClass('error'); errorMessage += '• Postal Code is required\n'; isValid = false; }
            if (!isValid) { showNotification('Please fix the following errors:\n' + errorMessage, 'error'); }
            return isValid;
        };

        window.showOrderSuccess = function(orderDetails) {
            const successHtml = `
                <div class="text-center py-4">
                    <div class="success-animation">
                        <i class="fas fa-check-circle fa-5x"></i>
                        <h3 class="mt-3" style="font-family:'Orbitron',sans-serif; color:#00ff88; text-shadow:0 0 20px rgba(0,255,136,0.5);">Order Confirmed!</h3>
                        <p style="color:var(--text-muted); font-family:'Rajdhani',sans-serif; text-transform:uppercase; letter-spacing:0.08em;">Thank you for your purchase!</p>
                    </div>
                    <div class="order-total mt-4">
                        <h6 style="font-family:'Orbitron',sans-serif; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.75rem;">Order Details</h6>
                        <p class="mb-1" style="font-family:'Share Tech Mono',monospace; font-size:0.8rem;"><strong>Order:</strong> ${orderDetails.orderNumber}</p>
                        <p class="mb-1" style="font-family:'Share Tech Mono',monospace; font-size:0.8rem;"><strong>Date:</strong> ${orderDetails.orderDate}</p>
                        <hr style="border-color:#2a2a2a; margin:0.5rem 0;">
                        <div class="d-flex justify-content-between">
                            <span style="font-family:'Rajdhani',sans-serif; text-transform:uppercase; font-size:0.85rem;">Total:</span>
                            <span style="font-family:'Share Tech Mono',monospace; color:var(--primary-color); text-shadow:0 0 8px rgba(255,0,64,0.4);">$${orderDetails.finalTotal.toFixed(2)}</span>
                        </div>
                    </div>
                </div>
            `;
            $('#checkoutContent').html(successHtml);
            $('#confirmOrderBtn').hide();
            $('.modal-footer .btn-secondary').text('Close');
        };

        window.processOrder = function() {
            if (!window.validateCheckoutForm()) { return; }
            const subtotal = shoppingCart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const shippingCost = window.shippingCost || 0;
            const finalTotal = subtotal + shippingCost;
            const orderDetails = {
                orderNumber: 'NXS-' + Date.now() + '-' + Math.random().toString(36).substr(2, 4).toUpperCase(),
                orderDate: new Date().toLocaleString(),
                items: shoppingCart.map(item => ({ id: item.id, name: item.name, price: item.price, quantity: item.quantity, total: item.price * item.quantity })),
                total: subtotal,
                shippingMethod: window.selectedShipping,
                shippingCost: shippingCost,
                finalTotal: finalTotal,
                customer: {
                    name: $('#fullName').val().trim(),
                    email: $('#email').val().trim(),
                    phone: $('#phone').val().trim(),
                    address: $('#address').val().trim(),
                    city: $('#city').val().trim(),
                    state: $('#state').val().trim(),
                    postalCode: $('#postalCode').val().trim()
                },
                status: 'pending',
                timestamp: new Date().toISOString()
            };
            const orders = JSON.parse(localStorage.getItem('orders') || '[]');
            orders.push(orderDetails);
            localStorage.setItem('orders', JSON.stringify(orders));
            window.showOrderSuccess(orderDetails);
            shoppingCart = [];
            saveCart();
            renderCart();
        };

        window.checkout = function() {
            if (shoppingCart.length === 0) { showNotification('Your cart is empty!', 'error'); return; }
            const cartModal = bootstrap.Modal.getInstance(document.getElementById('cartModal'));
            if (cartModal) { cartModal.hide(); }
            window.showCheckoutModal();
        };

        // ========== PRODUCT DETAIL FUNCTIONS ==========
        window.showProductDetail = function(productId) {
            $('#productDetailContent').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2" style="font-family:'Rajdhani',sans-serif; text-transform:uppercase; letter-spacing:0.08em; color:var(--text-muted);">Loading product data...</p>
                </div>
            `);

            $.ajax({
                url: `/api/product/${productId}`,
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const product = response.product;
                        window.currentProduct = product;

                        const stockStatus = product.stock > 0 ?
                            `<span class="badge bg-success">In Stock (${product.stock})</span>` :
                            `<span class="badge bg-danger">Out of Stock</span>`;

                        const categoryMap = {
                            'desktop':     'desktop',
                            'laptop':      'laptop',
                            'monitor':     'monitor',
                            'peripherals': 'peripherals',
                            'headset':     'headset',
                            'components':  'components',
                        };
                        const cat = (product.category || '').toLowerCase();
                        const imgFile = categoryMap[cat] || 'default';
                        const imgSrc = `/images/products/${imgFile}.png`;
                        const placeholderHtml = `<div class="product-image-placeholder" style="height:220px;border-radius:4px;"><div class="text-center" style="position:relative;z-index:1;"><i class="fas fa-microchip fa-3x"></i><p class="mb-0 mt-2">Product Image</p></div></div>`;

                        const productHtml = `
                            <div class="row">
                                <div class="col-md-5">
                                    <div style="overflow:hidden; border-radius:4px; border:1px solid rgba(255,0,64,0.15);">
                                        <img src="${imgSrc}"
                                             alt="${escapeHtml(product.name)}"
                                             style="width:100%; height:220px; object-fit:cover; object-position:center; display:block; filter:brightness(0.95) contrast(1.05);"
                                             onerror="this.parentElement.innerHTML='${placeholderHtml.replace(/'/g, "\\'")}'"
                                        >
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <h3 style="font-family:'Orbitron',sans-serif; font-size:0.95rem; text-transform:uppercase; margin-bottom:0.75rem;">${escapeHtml(product.name)}</h3>
                                    <div class="mb-2">
                                        <span class="h4 text-primary" style="font-family:'Share Tech Mono',monospace; text-shadow:0 0 12px rgba(255,0,64,0.5);">$${parseFloat(product.price).toFixed(2)}</span>
                                    </div>
                                    <div class="mb-2">${stockStatus}</div>
                                    <div class="mb-3">
                                        <p class="text-muted small" style="font-family:'Rajdhani',sans-serif; line-height:1.6;">${escapeHtml(product.description)}</p>
                                    </div>
                                    <small style="font-family:'Share Tech Mono',monospace; color:#444;">ID: #${product.id}</small>
                                </div>
                            </div>
                        `;

                        $('#productDetailContent').html(productHtml);

                        if (product.stock > 0) {
                            $('#modalAddToCartBtn').prop('disabled', false);
                        } else {
                            $('#modalAddToCartBtn').prop('disabled', true);
                        }
                    } else {
                        throw new Error(response.message || 'Product not found');
                    }
                },
                error: function(xhr) {
                    $('#productDetailContent').html(`
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2" style="color:var(--primary-color); filter:drop-shadow(0 0 8px rgba(255,0,64,0.5));"></i>
                            <p style="color:var(--text-muted); font-family:'Rajdhani',sans-serif; text-transform:uppercase;">Failed to load product data</p>
                        </div>
                    `);
                    $('#modalAddToCartBtn').prop('disabled', true);
                }
            });

            const modal = new bootstrap.Modal(document.getElementById('productDetailModal'));
            modal.show();
        };

        window.addCurrentProductToCart = function() {
            if (window.currentProduct) {
                const product = window.currentProduct;
                addToCart(product.id, product.name, product.price, product.stock);
            }
        };
    </script>
</body>

</html>
