<dl class="contact-list mb-0">
    <dt>Alamat</dt>
    <dd>{{ $site['address'] }}<br><a class="fs-6" href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($site['address']) }}" target="_blank" rel="noopener">Buka di Google Maps</a></dd>
    <dt>Jam buka</dt>
    <dd>{{ $site['hours'] }}</dd>
    <dt>WhatsApp</dt>
    <dd><a href="{{ \App\Models\SiteSetting::whatsappUrl() }}" target="_blank" rel="noopener">{{ $site['whatsapp'] }}</a></dd>
    <dt>Email</dt>
    <dd><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></dd>
</dl>
