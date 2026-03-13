@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            {{-- Hapus atau komentari logika default Laravel --}}
            {{-- @if (trim() === 'Laravel')
                <img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo">
            @else
                {{  }}
            @endif --}}

            {{-- Tambahkan Logo Aplikasi MindCare --}}
            {{-- Pastikan file logo ada di public/images/logo.png --}}
            <img src="{{ asset('images/logo.png') }}" class="logo" alt="{{ config('app.name') }}" style="max-height: 75px; width: auto;">
        </a>
    </td>
</tr>
