@switch($slug)
    @case('tokopedia')
        <svg class="w-7 h-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect width="32" height="32" rx="8" fill="#03AC0E" />
            <path d="M12.5 11.5a3.5 3.5 0 017 0" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
            <rect x="8.5" y="11.5" width="15" height="12.5" rx="3.5" fill="#ffffff" />
            <circle cx="13" cy="17" r="1.7" fill="#03AC0E" />
            <circle cx="19" cy="17" r="1.7" fill="#03AC0E" />
            <path d="M14.5 20.5c1 .8 2 .8 3 0" stroke="#03AC0E" stroke-width="1.6" stroke-linecap="round" />
        </svg>
        @break

    @case('bukalapak')
        <svg class="w-7 h-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect width="32" height="32" rx="8" fill="#E31E52" />
            <path d="M12 9h5.2a3.3 3.3 0 010 6.6H12V9zm0 6.6h5.8a3.6 3.6 0 010 7.2H12v-7.2z" stroke="#ffffff" stroke-width="2.2" stroke-linejoin="round" />
        </svg>
        @break

    @case('shopee')
        <svg class="w-7 h-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect width="32" height="32" rx="8" fill="#EE4D2D" />
            <path d="M12.5 11.5a3.5 3.5 0 017 0" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
            <rect x="8.5" y="11.5" width="15" height="12.5" rx="2.5" fill="#ffffff" />
            <path d="M18.3 15.2c-.5-.5-1.3-.7-2.2-.7-1.4 0-2.3.7-2.3 1.7 0 2 4.7 1.1 4.7 3.5 0 1.2-1 2-2.6 2-1.1 0-2-.3-2.6-.9" stroke="#EE4D2D" stroke-width="1.9" stroke-linecap="round" />
        </svg>
        @break

    @case('lazada')
        <svg class="w-7 h-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <defs>
                <linearGradient id="lazada-grad" x1="0" y1="0" x2="32" y2="32" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#0F146D" />
                    <stop offset="55%" stop-color="#E11D74" />
                    <stop offset="100%" stop-color="#F36D00" />
                </linearGradient>
            </defs>
            <rect width="32" height="32" rx="8" fill="url(#lazada-grad)" />
            <path d="M16 23.2l-6.4-4.7A4.2 4.2 0 0112 10.6c1.6 0 3 .9 4 2.2 1-1.3 2.4-2.2 4-2.2a4.2 4.2 0 012.4 7.9L16 23.2z" fill="#ffffff" />
        </svg>
        @break

    @case('blibli')
        <svg class="w-7 h-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect width="32" height="32" rx="8" fill="#0095DA" />
            <path d="M12.5 11a3.5 3.5 0 017 0" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
            <rect x="8.5" y="11" width="15" height="13" rx="3.5" fill="#ffffff" />
            <circle cx="13" cy="16.2" r="1.3" fill="#0095DA" />
            <circle cx="19" cy="16.2" r="1.3" fill="#0095DA" />
            <path d="M12.8 19.5c1 1.4 5.4 1.4 6.4 0" stroke="#0095DA" stroke-width="1.8" stroke-linecap="round" />
        </svg>
        @break
@endswitch
