@extends('layouts.app')

@section('title', 'About NEXUS GAMING')

@section('content')
    <!-- Page Header -->
    <div class="bg-primary text-white py-5 mb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.5rem;">&gt;&gt; SYSTEM INFO</div>
                    <h1 class="display-1 fw-bold mb-3">About Us</h1>
                    <p class="lead">The squad behind your ultimate gaming setup</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <!-- Our Story -->
        <div class="row g-4 align-items-stretch mb-5">
            <div class="col-lg-6">
                <div class="card border-0 overflow-hidden h-100" style="min-height:300px;">
                    <div style="height:100%; min-height:300px; background: linear-gradient(135deg, #0d0d0d 0%, #1a0008 50%, #0d0505 100%); display:flex; flex-direction:column; align-items:center; justify-content:center; position:relative; overflow:hidden;">
                        <div style="position:absolute; inset:0; background-image: linear-gradient(rgba(255,0,64,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,0,64,0.05) 1px, transparent 1px); background-size:30px 30px;"></div>
                        <i class="fas fa-server" style="font-size:5rem; color:var(--primary-color); filter:drop-shadow(0 0 25px rgba(255,0,64,0.6)); position:relative; z-index:1;"></i>
                        <p style="font-family:'Share Tech Mono',monospace; font-size:0.8rem; letter-spacing:0.15em; color:#aaa; margin-top:1rem; position:relative; z-index:1; text-transform:uppercase;">NEXUS GAMING</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card p-4 h-100">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.5rem;">&gt;&gt; OUR STORY</div>
                    <h2 class="display-5 fw-bold mb-3">Built by Gamers</h2>
                    <p style="font-family:'Rajdhani',sans-serif; color:#aaa; line-height:1.8; font-size:0.95rem; margin-bottom:1rem;">
                        Founded in 2024, NEXUS GAMING was born from a simple idea: every gamer deserves access to premium hardware without the markup. What started as a passion project between competitive players has grown into a trusted destination for serious gaming gear worldwide.
                    </p>
                    <p style="font-family:'Rajdhani',sans-serif; color:#aaa; line-height:1.8; font-size:0.95rem; margin-bottom:0;">
                        We test every product in real gaming conditions — not just benchmarks. If it doesn't hold up in a 12-hour ranked session, it doesn't make our shelves.
                    </p>
                </div>
            </div>
        </div>

        <!-- Our Mission -->
        <div class="row g-4 align-items-stretch mb-5 flex-row-reverse">
            <div class="col-lg-6">
                <div class="card border-0 overflow-hidden h-100" style="min-height:300px;">
                    <div style="height:100%; min-height:300px; background: linear-gradient(135deg, #0d0d0d 0%, #00101a 50%, #0d0d0d 100%); display:flex; flex-direction:column; align-items:center; justify-content:center; position:relative; overflow:hidden;">
                        <div style="position:absolute; inset:0; background-image: linear-gradient(rgba(0,212,255,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(0,212,255,0.04) 1px, transparent 1px); background-size:30px 30px;"></div>
                        <i class="fas fa-crosshairs" style="font-size:5rem; color:var(--accent-cyan); filter:drop-shadow(0 0 25px rgba(0,212,255,0.5)); position:relative; z-index:1;"></i>
                        <p style="font-family:'Share Tech Mono',monospace; font-size:0.8rem; letter-spacing:0.15em; color:#aaa; margin-top:1rem; position:relative; z-index:1; text-transform:uppercase;">OUR MISSION</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card p-4 h-100">
                    <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--accent-cyan); text-transform:uppercase; margin-bottom:0.5rem;">&gt;&gt; MISSION OBJECTIVE</div>
                    <h2 class="display-5 fw-bold mb-3">Power the Player</h2>
                    <p style="font-family:'Rajdhani',sans-serif; color:#aaa; line-height:1.8; font-size:0.95rem; margin-bottom:1rem;">
                        To give every type of gamer — from bedroom streamers to esports pros — access to hardware that removes the hardware as a limitation. We believe your skill should be the only variable.
                    </p>
                    <p style="font-family:'Rajdhani',sans-serif; color:#aaa; line-height:1.8; font-size:0.95rem; margin-bottom:0;">
                        We're committed to sustainable packaging, ethical manufacturing partners, and giving back 1% of profits to youth gaming development programs.
                    </p>
                </div>
            </div>
        </div>

        <!-- Core Values -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-4">
                <div style="font-family:'Share Tech Mono',monospace; font-size:0.7rem; letter-spacing:0.2em; color:var(--primary-color); text-transform:uppercase; margin-bottom:0.5rem;">&gt;&gt; CORE MODULES</div>
                <h2 class="display-5 fw-bold mb-2">Our Core Values</h2>
                <p class="lead">The principles we run on</p>
                <div class="glow-divider w-25 mx-auto mt-3" style="height:2px;"></div>
            </div>

            <div class="row g-4">
                @php
                    $values = [
                        ['icon' => 'fa-user-shield', 'title' => 'Player First', 'desc' => 'Every decision starts with one question: does this help our customers win? Service is not an afterthought — it\'s our core mechanic.'],
                        ['icon' => 'fa-medal', 'title' => 'Quality Tested', 'desc' => 'Every product is stress-tested under real gaming conditions. If it doesn\'t survive our lab, it doesn\'t reach your build.'],
                        ['icon' => 'fa-leaf', 'title' => 'Sustainable', 'desc' => 'Gaming shouldn\'t cost the planet. We use recycled packaging and partner only with eco-conscious manufacturers.'],
                        ['icon' => 'fa-users', 'title' => 'Community', 'desc' => 'We\'re part of the gaming community, not just a vendor. We sponsor local tournaments and support upcoming players.'],
                        ['icon' => 'fa-microchip', 'title' => 'Innovation', 'desc' => 'We\'re always researching the next breakthrough in gaming tech, so you\'re always one step ahead of the competition.'],
                        ['icon' => 'fa-lock', 'title' => 'Trust & Integrity', 'desc' => 'No hidden fees, no fake reviews, no nonsense. What you see is what you get — always.'],
                    ];
                @endphp

                @foreach($values as $value)
                    <div class="col-md-4">
                        <div class="card p-4 h-100 text-center" style="transition: all 0.3s;">
                            <div class="mb-3">
                                <i class="fas {{ $value['icon'] }} fa-3x text-primary" style="filter: drop-shadow(0 0 12px rgba(255,0,64,0.4));"></i>
                            </div>
                            <h3 style="font-family:'Orbitron',sans-serif; font-size:0.85rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.75rem;">{{ $value['title'] }}</h3>
                            <p style="font-family:'Rajdhani',sans-serif; color:#888; font-size:0.9rem; line-height:1.6; margin-bottom:0;">{{ $value['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
