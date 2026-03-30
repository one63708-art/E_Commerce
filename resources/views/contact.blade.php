@extends('layouts.app')

@section('title', 'Contact — NEXUS GAMING')

@section('content')
    <!-- Page Header -->
    <div class="bg-primary text-white py-5 mb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.5rem;">&gt;&gt; OPEN COMMS CHANNEL</div>
                    <h1 class="display-1 fw-bold mb-3">Contact Us</h1>
                    <p class="lead">Support online — we respond fast</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="card p-4 h-100">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.75rem;">&gt;&gt; CONTACT NODES</div>
                    <h2 class="display-5 fw-bold mb-3">Get In Touch</h2>
                    <p style="font-family:'Rajdhani',sans-serif; color:#888; font-size:0.9rem; line-height:1.7; margin-bottom:1.5rem;">
                        Have a question about a build, a product, or your order? Our team is always online. Hit us up.
                    </p>

                    <div class="mb-3">
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-map-marker-alt fa-2x text-primary me-3 mt-1" style="filter:drop-shadow(0 0 8px rgba(255,0,64,0.4));"></i>
                            <div>
                                <h3 style="font-family:'Orbitron',sans-serif; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:#ccc; margin-bottom:0.3rem;">Headquarters</h3>
                                <p style="font-family:'Rajdhani',sans-serif; color:#777; font-size:0.9rem; margin-bottom:0;">123 Tech District<br>New York, NY 10001<br>United States</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-phone-alt fa-2x text-primary me-3 mt-1" style="filter:drop-shadow(0 0 8px rgba(255,0,64,0.4));"></i>
                            <div>
                                <h3 style="font-family:'Orbitron',sans-serif; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:#ccc; margin-bottom:0.3rem;">Hotline</h3>
                                <p style="font-family:'Share Tech Mono',monospace; color:#777; font-size:0.85rem; margin-bottom:0;">+1 (555) 123-4567<br><span style="font-size:0.75rem; color:#555;">MON–FRI 09:00–18:00 EST</span></p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-envelope fa-2x text-primary me-3 mt-1" style="filter:drop-shadow(0 0 8px rgba(255,0,64,0.4));"></i>
                            <div>
                                <h3 style="font-family:'Orbitron',sans-serif; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:#ccc; margin-bottom:0.3rem;">Email</h3>
                                <p style="font-family:'Share Tech Mono',monospace; color:#777; font-size:0.8rem; margin-bottom:0;">info@nexusgaming.gg<br>support@nexusgaming.gg</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <i class="fas fa-clock fa-2x text-primary me-3 mt-1" style="filter:drop-shadow(0 0 8px rgba(255,0,64,0.4));"></i>
                            <div>
                                <h3 style="font-family:'Orbitron',sans-serif; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:#ccc; margin-bottom:0.3rem;">Hours</h3>
                                <p style="font-family:'Share Tech Mono',monospace; color:#777; font-size:0.75rem; margin-bottom:0;">
                                    MON–FRI: 09:00–18:00<br>
                                    SAT: 10:00–16:00<br>
                                    SUN: OFFLINE
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Social -->
                    <div class="mt-4 pt-3" style="border-top: 1px solid #1e1e1e;">
                        <h3 style="font-family:'Orbitron',sans-serif; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:#ccc; margin-bottom:0.75rem;">Follow the Squad</h3>
                        <div class="d-flex gap-3">
                            <a href="#" style="color:#666; font-size:1.4rem; transition:all 0.2s;" onmouseover="this.style.color='var(--primary-color)'; this.style.filter='drop-shadow(0 0 8px rgba(255,0,64,0.6))'" onmouseout="this.style.color='#666'; this.style.filter='none'"><i class="fab fa-discord"></i></a>
                            <a href="#" style="color:#666; font-size:1.4rem; transition:all 0.2s;" onmouseover="this.style.color='var(--primary-color)'; this.style.filter='drop-shadow(0 0 8px rgba(255,0,64,0.6))'" onmouseout="this.style.color='#666'; this.style.filter='none'"><i class="fab fa-twitter"></i></a>
                            <a href="#" style="color:#666; font-size:1.4rem; transition:all 0.2s;" onmouseover="this.style.color='var(--primary-color)'; this.style.filter='drop-shadow(0 0 8px rgba(255,0,64,0.6))'" onmouseout="this.style.color='#666'; this.style.filter='none'"><i class="fab fa-instagram"></i></a>
                            <a href="#" style="color:#666; font-size:1.4rem; transition:all 0.2s;" onmouseover="this.style.color='var(--primary-color)'; this.style.filter='drop-shadow(0 0 8px rgba(255,0,64,0.6))'" onmouseout="this.style.color='#666'; this.style.filter='none'"><i class="fab fa-twitch"></i></a>
                            <a href="#" style="color:#666; font-size:1.4rem; transition:all 0.2s;" onmouseover="this.style.color='var(--primary-color)'; this.style.filter='drop-shadow(0 0 8px rgba(255,0,64,0.6))'" onmouseout="this.style.color='#666'; this.style.filter='none'"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card p-4">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.75rem;">&gt;&gt; SEND MESSAGE</div>
                    <h2 class="display-5 fw-bold mb-4">Transmit Message</h2>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Your Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}" required
                                       placeholder="Enter your callsign">
                                @error('name')
                                    <div class="invalid-feedback" style="font-family:'Share Tech Mono',monospace; font-size:0.75rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required
                                       placeholder="your@email.com">
                                @error('email')
                                    <div class="invalid-feedback" style="font-family:'Share Tech Mono',monospace; font-size:0.75rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subject *</label>
                                <input type="text" class="form-control @error('subject') is-invalid @enderror"
                                       id="subject" name="subject" value="{{ old('subject') }}" required
                                       placeholder="What's the issue?">
                                @error('subject')
                                    <div class="invalid-feedback" style="font-family:'Share Tech Mono',monospace; font-size:0.75rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror"
                                          id="message" name="message" rows="6" required
                                          placeholder="Describe your issue or question in detail...">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback" style="font-family:'Share Tech Mono',monospace; font-size:0.75rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Send Transmission
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Map Placeholder -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card overflow-hidden" style="border: 1px solid rgba(255,0,64,0.2) !important;">
                    <div style="height:300px; background: linear-gradient(135deg, #0a0a0a 0%, #1a0008 50%, #0a0a0a 100%); display:flex; flex-direction:column; align-items:center; justify-content:center; position:relative; overflow:hidden;">
                        <div style="position:absolute; inset:0; background-image: linear-gradient(rgba(255,0,64,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255,0,64,0.04) 1px, transparent 1px); background-size:40px 40px;"></div>
                        <i class="fas fa-map-marked-alt" style="font-size:4rem; color:var(--primary-color); filter:drop-shadow(0 0 20px rgba(255,0,64,0.6)); position:relative; z-index:1;"></i>
                        <p style="font-family:'Orbitron',sans-serif; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.15em; color:#ccc; margin-top:1rem; position:relative; z-index:1;">HQ Location</p>
                        <p style="font-family:'Share Tech Mono',monospace; font-size:0.75rem; color:#555; margin-top:0.5rem; position:relative; z-index:1;">123 Tech District, New York, NY 10001</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
