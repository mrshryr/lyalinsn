<div>
    
    <div>
        @auth
            @if ($cartCount > 0)
                <span wire:poll="refreshCartCount">{{ $cartCount }}</span>
            @endif
        @endauth
    </div>
</div>
