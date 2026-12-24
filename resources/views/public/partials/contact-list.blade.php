<dl class="contact-list {{ $onLight ?? false ? 'on-light' : '' }}">
    <div>
        <dt>Alamat</dt>
        <dd>{{ $site['address'] }}<br><a class="small" href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($site['address']) }}" target="_blank" rel="noopener">Buka di Google Maps</a></dd>
    </div>
    <div>
        <dt>Jam buka</dt>
        <dd>{{ $site['hours'] }}</dd>
    </div>
    <div>
        <dt>WhatsApp</dt>
        <dd><a href="{{ \App\Models\SiteSetting::whatsappUrl() }}" target="_blank" rel="noopener">{{ $site['whatsapp'] }}</a></dd>
    </div>
    <div>
        <dt>Email</dt>
        <dd><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></dd>
    </div>
</dl>
