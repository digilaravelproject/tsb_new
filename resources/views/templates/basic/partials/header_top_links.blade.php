<div class="nav--links">
    @php
        $menus = $headerOne->links ?? [];
    @endphp
    @if ($menus)
        <ul>
            @foreach ($menus as $menu)
                <li>
                    <a href="{{ url($menu->url) }}">
                        @if(strtolower($menu->name) == 'cookie policy')
                            <i class="fas fa-cookie-bite" style="color:#fff; margin-right:6px;"></i>
                        @elseif(strtolower($menu->name) == 'track order')
                            <i class="fas fa-truck" style="color:#fff; margin-right:6px;"></i>
                        @endif
                        {{ __($menu->name) }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
