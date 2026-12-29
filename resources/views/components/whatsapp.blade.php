@if($site->whatsappUrl())
<a href="{{ $site->whatsappUrl() }}" target="_blank" rel="noopener" class="floating-wa" aria-label="{{ $site->get('whatsapp_label', 'WhatsApp Sales') }}">
    <div class="wa-icon"><svg viewBox="0 0 24 24" width="26" height="26" fill="#25D366" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.2-.2.3-.8 1-.9 1.1-.2.2-.3.2-.6.1-.3-.2-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.5-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.100 2.900 1.200 3.100c.2.2 2.100 3.200 5.100 4.500.7.3 1.300.5 1.700.6.7.2 1.400.2 1.900.1.6-.1 1.800-.7 2-1.400.3-.7.3-1.300.2-1.400-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.600 15L2 22l5.100-1.300A10 10 0 1 0 12 2zm0 18.200c-1.600 0-3.100-.4-4.400-1.200l-.3-.2-3 .8.8-2.900-.2-.3A8.200 8.200 0 1 1 12 20.200z"/></svg></div>
    <div class="wa-text"><div class="wa-title">{{ $site->get('whatsapp_label', 'WhatsApp Sales') }}</div><div class="wa-subtitle">Chat dengan kami</div></div>
</a>
@endif
