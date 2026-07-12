@php
    $displayName = $profile?->name ?? 'Adelia Rizky Cantika';
    $displayEmail = $profile?->email ?? 'adeliarizkycantikaa@gmail.com';
    $displayPhone = $profile?->phone ?? '081617641959';
    $displayLocation = $profile?->location ?? 'Tangerang, Indonesia';
@endphp

<style>
    .contact-stitch-section {
        padding: 82px 0 92px;
        background:
            radial-gradient(circle at 8% 18%, rgba(36, 87, 214, .08), transparent 24%),
            radial-gradient(circle at 92% 10%, rgba(36, 87, 214, .07), transparent 26%),
            linear-gradient(180deg, #f7f8ff 0%, #ffffff 100%);
    }

    .contact-stitch-grid {
        display: grid;
        grid-template-columns: .95fr 1.05fr;
        gap: 78px;
        align-items: start;
    }

    .contact-stitch-copy {
        padding-top: 8px;
    }

    .contact-kicker {
        margin-bottom: 12px;
        color: var(--primary);
        font-size: 15px;
        font-weight: 950;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    .contact-stitch-copy h1 {
        margin: 0;
        color: var(--text);
        font-size: clamp(38px, 5vw, 54px);
        line-height: 1.08;
        letter-spacing: -1.8px;
    }

    .contact-stitch-copy p {
        max-width: 610px;
        margin: 28px 0 0;
        color: #667085;
        font-size: 19px;
        line-height: 1.55;
    }

    .contact-info-list {
        display: grid;
        gap: 30px;
        margin-top: 44px;
    }

    .contact-info-item {
        display: grid;
        grid-template-columns: 56px 1fr;
        gap: 18px;
        align-items: center;
    }

    .contact-info-icon {
        width: 56px;
        height: 56px;
        display: grid;
        place-items: center;
        border-radius: 999px;
        color: var(--primary);
        background: #dfe8ff;
    }

    .contact-info-icon svg {
        width: 25px;
        height: 25px;
    }

    .contact-info-item small {
        display: block;
        margin-bottom: 2px;
        color: #667085;
        font-size: 16px;
        font-weight: 800;
    }

    .contact-info-item strong,
    .contact-info-item a {
        display: block;
        color: var(--text);
        font-size: 19px;
        font-weight: 500;
        line-height: 1.35;
        word-break: break-word;
    }

    .contact-form-card {
        padding: 36px;
        border-radius: 28px;
        background: #ffffff;
        border: 1px solid rgba(220, 230, 245, .98);
        box-shadow: 0 20px 52px rgba(16, 24, 40, .08);
    }

    .contact-form-group {
        margin-bottom: 22px;
    }

    .contact-form-label {
        display: block;
        margin-bottom: 8px;
        color: var(--text);
        font-size: 16px;
        font-weight: 850;
    }

    .contact-form-input,
    .contact-form-textarea {
        width: 100%;
        border: 1px solid #d8deea;
        background: #fbfcff;
        color: var(--text);
        outline: none;
        transition: .2s ease;
        font-size: 18px;
        font-weight: 500;
    }

    .contact-form-input {
        height: 58px;
        padding: 0 18px;
        border-radius: 15px;
    }

    .contact-form-textarea {
        min-height: 142px;
        padding: 18px;
        border-radius: 15px;
        resize: vertical;
    }

    .contact-form-input::placeholder,
    .contact-form-textarea::placeholder {
        color: #7b8495;
    }

    .contact-form-input:focus,
    .contact-form-textarea:focus {
        border-color: rgba(36, 87, 214, .72);
        background: #ffffff;
        box-shadow: 0 0 0 5px rgba(36, 87, 214, .10);
    }

    .contact-form-error {
        margin-top: 7px;
        color: #ef4444;
        font-size: 13px;
        font-weight: 750;
    }

    .contact-form-success {
        margin-bottom: 22px;
        padding: 14px 16px;
        border-radius: 15px;
        color: #15803d;
        background: rgba(34, 197, 94, .10);
        border: 1px solid rgba(34, 197, 94, .24);
        font-size: 14px;
        font-weight: 850;
    }

    .contact-submit-button {
        width: 100%;
        min-height: 58px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border: 0;
        border-radius: 13px;
        color: #ffffff;
        background: #0f4cc4;
        box-shadow: 0 16px 32px rgba(15, 76, 196, .22);
        cursor: pointer;
        font-size: 16px;
        font-weight: 950;
        transition: .2s ease;
    }

    .contact-submit-button:hover {
        transform: translateY(-1px);
        background: #0d43ae;
        box-shadow: 0 20px 42px rgba(15, 76, 196, .28);
    }

    .contact-submit-button:disabled {
        cursor: not-allowed;
        opacity: .72;
        transform: none;
    }

    .contact-submit-icon {
        width: 20px;
        height: 20px;
    }

    @media (max-width: 980px) {
        .contact-stitch-grid {
            grid-template-columns: 1fr;
            gap: 42px;
        }

        .contact-stitch-copy p {
            max-width: 100%;
        }
    }

    @media (max-width: 640px) {
        .contact-stitch-section {
            padding: 54px 0 68px;
        }

        .contact-stitch-copy h1 {
            font-size: 38px;
        }

        .contact-stitch-copy p {
            margin-top: 20px;
            font-size: 16px;
        }

        .contact-info-list {
            gap: 22px;
            margin-top: 34px;
        }

        .contact-info-item {
            grid-template-columns: 50px 1fr;
            gap: 14px;
        }

        .contact-info-icon {
            width: 50px;
            height: 50px;
        }

        .contact-info-item strong,
        .contact-info-item a {
            font-size: 16px;
        }

        .contact-form-card {
            padding: 22px;
            border-radius: 24px;
        }

        .contact-form-input {
            height: 54px;
            font-size: 16px;
        }

        .contact-form-textarea {
            font-size: 16px;
        }
    }
</style>

<div>
    <section class="contact-stitch-section">
        <div class="container">
            <div class="contact-stitch-grid">
                <div class="contact-stitch-copy">
                    <div class="contact-kicker">
                        Get In Touch
                    </div>

                    <h1>
                        Let's work together
                    </h1>

                    <p>
                        Interested in collaborating or have a project in mind? Feel free to
                        reach out. I'm always open to discussing new opportunities and
                        technical challenges.
                    </p>

                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M4 6.5h16v11H4v-11Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="m4.5 7 7.5 6 7.5-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <div>
                                <small>Email</small>
                                <a href="mailto:{{ $displayEmail }}">
                                    {{ $displayEmail }}
                                </a>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M8.5 5.5 10 9l-2 1.5c1.2 2.5 3 4.3 5.5 5.5l1.5-2 3.5 1.5v3c0 .8-.7 1.5-1.5 1.5C9.5 20 4 14.5 4 7c0-.8.7-1.5 1.5-1.5h3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <div>
                                <small>Phone</small>
                                <a href="tel:{{ $displayPhone }}">
                                    {{ $displayPhone }}
                                </a>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21s7-5.2 7-12a7 7 0 1 0-14 0c0 6.8 7 12 7 12Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="M12 11.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" stroke="currentColor" stroke-width="2"/>
                                </svg>
                            </div>

                            <div>
                                <small>Location</small>
                                <strong>
                                    {{ $displayLocation }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>

                <form wire:submit="submit" class="contact-form-card">
                    @if ($success ?? false)
                        <div class="contact-form-success">
                            Pesan berhasil dikirim. Terima kasih sudah menghubungi saya.
                        </div>
                    @endif

                    <div class="contact-form-group">
                        <label class="contact-form-label" for="name">
                            Name
                        </label>

                        <input
                            id="name"
                            type="text"
                            class="contact-form-input"
                            wire:model="name"
                            placeholder="John Doe"
                        >

                        @error('name')
                            <div class="contact-form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="contact-form-group">
                        <label class="contact-form-label" for="email">
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            class="contact-form-input"
                            wire:model="email"
                            placeholder="john@example.com"
                        >

                        @error('email')
                            <div class="contact-form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="contact-form-group">
                        <label class="contact-form-label" for="subject">
                            Subject
                        </label>

                        <input
                            id="subject"
                            type="text"
                            class="contact-form-input"
                            wire:model="subject"
                            placeholder="Project Inquiry"
                        >

                        @error('subject')
                            <div class="contact-form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="contact-form-group">
                        <label class="contact-form-label" for="message">
                            Message
                        </label>

                        <textarea
                            id="message"
                            class="contact-form-textarea"
                            wire:model="message"
                            placeholder="Hello Adelia..."
                        ></textarea>

                        @error('message')
                            <div class="contact-form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="contact-submit-button" wire:loading.attr="disabled">
                        <span wire:loading.remove>
                            Send Message
                        </span>

                        <span wire:loading>
                            Sending...
                        </span>

                        <svg class="contact-submit-icon" viewBox="0 0 24 24" fill="none">
                            <path d="M4 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </section>
</div>