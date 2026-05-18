@php
    $displayEmail = $profile?->email ?? 'adelia.ramadhani@example.com';
    $displayPhone = $profile?->phone ?? '+62 812-3456-7890';
    $displayLocation = $profile?->location ?? 'Indonesia';
@endphp

<div>
    <section class="section">
        <div class="container">
            <div class="contact-panel">
                <div class="grid grid-2" style="align-items: center;">
                    <div>
                        <div class="eyebrow">Get In Touch</div>

                        <h1 class="section-title">
                            Let’s Work Together
                        </h1>

                        <p class="section-description">
                            Punya project, ide, atau ingin berkolaborasi? Kirim pesan melalui form ini.
                            Data pesan akan masuk ke database dan dapat dibaca melalui Filament Admin Panel.
                        </p>

                        <div class="contact-info-grid">
                            <div class="contact-mini">
                                <div class="contact-icon">✉</div>
                                <div>
                                    <strong>Email</strong>
                                    <span>{{ $displayEmail }}</span>
                                </div>
                            </div>

                            <div class="contact-mini">
                                <div class="contact-icon">☎</div>
                                <div>
                                    <strong>Phone</strong>
                                    <span>{{ $displayPhone }}</span>
                                </div>
                            </div>

                            <div class="contact-mini">
                                <div class="contact-icon">⌖</div>
                                <div>
                                    <strong>Location</strong>
                                    <span>{{ $displayLocation }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-card">
                        @if ($success)
                            <div class="alert-success">
                                Pesan berhasil dikirim. Terima kasih sudah menghubungi saya.
                            </div>
                        @endif

                        <form wire:submit.prevent="submit">
                            <div class="form-row">
                                <div class="form-group">
                                    <input
                                        wire:model="name"
                                        type="text"
                                        class="input"
                                        placeholder="Your Name"
                                    >

                                    @error('name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input
                                        wire:model="email"
                                        type="email"
                                        class="input"
                                        placeholder="Email Address"
                                    >

                                    @error('email')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <input
                                    wire:model="subject"
                                    type="text"
                                    class="input"
                                    placeholder="Subject"
                                >

                                @error('subject')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <textarea
                                    wire:model="message"
                                    class="textarea"
                                    placeholder="Message"
                                ></textarea>

                                @error('message')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%;" wire:loading.attr="disabled">
                                <span wire:loading.remove>✈ Send Message</span>
                                <span wire:loading>Sending...</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>