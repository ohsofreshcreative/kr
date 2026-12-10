@php
$contact = get_field('g_contact_info', 'option');
$socials = get_field('social_media', 'option');
$logo_footer = get_field('logo_footer', 'option');
$footer_background = get_field('footer_background', 'option');
@endphp

<footer class="l-footer footer relative overflow-hidden text-white" style="background: linear-gradient(270deg, #18260C 0%, #12170E 100%);">
    
    <div class="absolute left-[122px] top-[113px] w-[88px] h-[88px] bg-cream opacity-10 blur-[25px] pointer-events-none"></div>
    <div class="absolute left-[857px] bottom-[171px] w-[88px] h-[88px] bg-secondary opacity-10 blur-[25px] pointer-events-none"></div>
    <div class="absolute right-[147px] top-[42px] w-[88px] h-[88px] bg-secondary opacity-10 blur-[25px] pointer-events-none"></div>

    <div class="relative z-10 overflow-hidden">
        <div class="c-main px-6 pt-12 pb-16 lg:pt-20 lg:pb-24 relative">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-12 relative z-10 items-start">
                
                <div class="flex flex-col items-start gap-3 max-w-sm">
                    @if(!empty($logo_footer))
                    <a href="{{ home_url('/') }}" class="inline-block mb-1">
                        <img
                            src="{{ $logo_footer['url'] }}"
                            alt="{{ get_bloginfo('name') }}"
                            class="max-w-[170px] h-auto">
                    </a>
                    @endif

                    <div class="w-full h-[1px] bg-primary/40 my-1"></div>
                    
                    @if(!empty($contact['phone']))
                    <a href="tel:{{ str_replace(' ', '', $contact['phone']) }}" class="__phone !text-primary-100 hover:opacity-80 transition-opacity">
                        {{ $contact['phone'] }}
                    </a>
                    @endif
                    
                    @if(!empty($contact['mail']))
                    <a href="mailto:{{ $contact['mail'] }}" class="__mail !text-primary-100 hover:opacity-80 transition-opacity">
                        {{ $contact['mail'] }}
                    </a>
                    @endif
                    
                    @if(!empty($socials))
                    <div class="flex items-center gap-3 mt-2">
                        @foreach($socials as $social)
                        <a href="{{ $social['link'] }}" target="_blank" class="hover:opacity-80 transition-opacity">
                            <img src="{{ get_template_directory_uri() }}/resources/images/{{ $social['icon'] }}.svg" alt="{{ $social['icon'] }}" class="w-6 h-6">
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>

                @if (is_active_sidebar('sidebar-footer-1'))
                <div class="__widgets flex flex-col gap-3">
                    @php(dynamic_sidebar('sidebar-footer-1'))
                </div>
                @endif

                @if (is_active_sidebar('sidebar-footer-2'))
                <div class="__widgets flex flex-col gap-3">
                    @php(dynamic_sidebar('sidebar-footer-2'))
                </div>
                @endif

            </div>
        </div>

        <img 
            class="absolute -right-60 -bottom-60  w-100 pointer-events-none opacity-90 z-0" 
            src="{{ get_template_directory_uri() }}/resources/images/circle.svg" 
            alt="dekoracja"
        />
    </div>

    <div class="footer-bottom relative z-20 border-t border-primary/30 w-full">
        <div class="c-main px-6 py-8 flex flex-col md:flex-row justify-start md:justify-center items-start md:items-center gap-6 md:gap-6 text-left md:text-center">
            
            <p class="text-xs lg:text-sm text-white/80 max-w-[280px] md:max-w-none md:border-r md:border-primary/40 md:pr-6">
                Copyright ©{{ date('Y') }} {{ get_bloginfo('name') }}. All rights reserved.
            </p>

            <p class="flex items-center gap-2 text-xs lg:text-sm text-white/80">
                Designed &amp; Developed by
                <a target="_blank" rel="nofollow" href="https://www.ohsofresh.pl" title="OhSoFresh">
                    <img class="h-4 w-auto" src="{{ get_template_directory_uri() }}/resources/images/ohsofresh.svg" alt="OhSoFresh">
                </a>
            </p>

        </div>
    </div>
    
</footer>