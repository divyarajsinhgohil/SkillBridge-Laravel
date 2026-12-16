{{-- The last sheet on the board. Its tear-off tabs are the footer navigation. --}}
<footer class="foot">
    <div class="foot__sheet paper-canary">
        <div class="wrap">
            @hasSection('closing')
                @yield('closing')
            @else
                <p class="foot__line" data-rise data-soft>Trade knowledge. Meet good people.<br>Build skills that actually matter.</p>
            @endif
        </div>
    </div>
    <nav class="foot__tabs paper-canary" aria-label="Footer" data-unfold>
        <a href="{{ route('skills.index') }}"><span>Explore skills</span></a>
        <a href="{{ auth()->check() ? route('skills.create') : route('register') }}"><span>Offer a skill</span></a>
        <a href="{{ route('home') }}#how-it-works"><span>How it works</span></a>
        <span class="foot__torn" aria-hidden="true"></span>
        <a href="{{ route('home') }}#why-skillbridge"><span>Why SkillBridge</span></a>
        <a href="{{ route('contact') }}"><span>Contact us</span></a>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"><span>{{ auth()->check() ? 'My space' : 'My account' }}</span></a>
    </nav>
    <div class="wrap foot__base">
        <x-brand/>
        <p>© {{ date('Y') }} SkillBridge. Made for curious people.</p>
    </div>
</footer>
