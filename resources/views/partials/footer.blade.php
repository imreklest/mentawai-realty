<footer class="mt-16 bg-navy text-white">

  <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:grid-cols-2">

    <div>

      <p class="text-xl font-extrabold">
        {{ $settings->site_name }}
      </p>

      <p class="mt-1 text-sm text-white/70">
        Real Estate Agency &amp; Property Consultant
      </p>

    </div>

    <div class="text-sm sm:text-right">

      <p class="text-white/70">
        WhatsApp
      </p>

      <a href="" target="_blank" rel="noopener noreferrer" class="text-lg font-bold text-brand">

        {{ $settings->whatsapp_number ?? '' }}

      </a>

    </div>

  </div>

  <div class="border-t border-white/10 py-4 text-center text-xs text-white/60">

    &copy; {{ date('Y') }} {{ $settings->site_name }}.
    Hak cipta dilindungi.

  </div>

</footer>

<!-- Floating WhatsApp Button -->
<a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp"
  class="fixed bottom-5 right-5 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105">

  <svg viewBox="0 0 24 24" class="h-8 w-8 fill-current" aria-hidden="true">

    <path
      d="M12.04 2a9.9 9.9 0 0 0-8.45 15.05L2 22l5.1-1.34A9.9 9.9 0 1 0 12.04 2Zm0 18.1a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.03.8.81-2.95-.2-.31a8.2 8.2 0 1 1 6.9 3.78Zm4.5-6.13c-.25-.12-1.46-.72-1.69-.8-.23-.09-.39-.13-.56.12-.16.25-.64.8-.78.97-.14.16-.29.18-.54.06a6.7 6.7 0 0 1-3.3-2.88c-.25-.43.25-.4.72-1.33.08-.16.04-.3-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.41-.56-.42h-.47c-.16 0-.43.06-.65.3-.23.25-.87.85-.87 2.07s.89 2.4 1.01 2.57c.12.16 1.75 2.67 4.24 3.75 1.57.68 2.19.74 2.98.62.48-.07 1.46-.6 1.67-1.17.2-.58.2-1.07.14-1.17-.06-.1-.23-.16-.47-.28Z" />

  </svg>

</a>
