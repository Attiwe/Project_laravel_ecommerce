<x-filament-panels::page.simple>
    <style>
        body:has(.velora-login) {
            background: #f4f5ef;
        }

        body:has(.velora-login) .fi-simple-main-ctn {
            width: min(100% - 2rem, 1120px);
            max-width: 1120px;
            padding-block: 2rem;
        }

        body:has(.velora-login) .fi-simple-main {
            max-width: none;
            padding: 0;
            overflow: hidden;
            border: 1px solid rgba(20, 50, 40, .08);
            border-radius: 28px;
            background: #fff;
            box-shadow: 0 28px 80px rgba(22, 48, 39, .12);
        }

        .velora-login {
            display: grid;
            grid-template-columns: minmax(0, 1.02fr) minmax(360px, .98fr);
            min-height: 650px;
            color: #17392f;
        }

        .velora-login__story {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: clamp(2rem, 5vw, 4.5rem);
            color: #f7f8f2;
            background:
                radial-gradient(circle at 85% 18%, rgba(193, 218, 164, .22), transparent 28%),
                radial-gradient(circle at 10% 90%, rgba(174, 198, 144, .18), transparent 32%),
                linear-gradient(145deg, #173c32 0%, #245747 58%, #102e27 100%);
        }

        .velora-login__story::after {
            position: absolute;
            right: -115px;
            bottom: -175px;
            width: 440px;
            height: 440px;
            border: 1px solid rgba(244, 246, 232, .18);
            border-radius: 50%;
            box-shadow: 0 0 0 35px rgba(244,246,232,.035), 0 0 0 75px rgba(244,246,232,.025);
            content: "";
            pointer-events: none;
        }

        .velora-login__brand {
            position: relative;
            z-index: 1;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: .34em;
        }

        .velora-login__message {
            position: relative;
            z-index: 1;
            max-width: 470px;
            margin-block: 4rem;
        }

        .velora-login__eyebrow {
            margin-bottom: 1.2rem;
            color: #c9d8bd;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .22em;
            text-transform: uppercase;
        }

        .velora-login__message h1 {
            margin: 0;
            color: #fff;
            font-family: Georgia, serif;
            font-size: clamp(2.7rem, 5vw, 4.6rem);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: 1.04;
        }

        .velora-login__message p {
            max-width: 390px;
            margin-top: 1.5rem;
            color: rgba(247, 248, 242, .76);
            font-size: 1rem;
            line-height: 1.8;
        }

        .velora-login__foot {
            position: relative;
            z-index: 1;
            color: rgba(247, 248, 242, .58);
            font-size: .75rem;
            letter-spacing: .04em;
        }

        .velora-login__form {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(2rem, 5vw, 5rem);
            background: #fff;
        }

        .velora-login__form h2 {
            margin: 0;
            color: #17392f;
            font-family: Georgia, serif;
            font-size: clamp(2rem, 3vw, 2.7rem);
            font-weight: 400;
            letter-spacing: -.035em;
        }

        .velora-login__form-intro {
            margin: .7rem 0 2.2rem;
            color: #77847c;
            font-size: .92rem;
            line-height: 1.7;
        }

        .velora-login__form .fi-btn {
            min-height: 3.15rem;
            border-radius: .8rem;
            font-weight: 700;
        }

        .velora-login__form .fi-input-wrp {
            border-radius: .75rem;
            box-shadow: none;
        }

        .velora-login__secure {
            margin-top: 1.5rem;
            color: #8a968e;
            font-size: .75rem;
            text-align: center;
        }

        @media (max-width: 760px) {
            body:has(.velora-login) .fi-simple-main-ctn {
                width: min(100% - 1rem, 540px);
                padding-block: .5rem;
            }

            body:has(.velora-login) .fi-simple-main {
                border-radius: 20px;
            }

            .velora-login {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .velora-login__story {
                min-height: 235px;
                padding: 1.6rem;
            }

            .velora-login__message {
                margin-block: 2.3rem 1rem;
            }

            .velora-login__message h1 {
                max-width: 430px;
                font-size: 2.5rem;
            }

            .velora-login__message p,
            .velora-login__foot {
                display: none;
            }

            .velora-login__form {
                padding: 2rem 1.5rem 2.2rem;
            }
        }

        @media (max-width: 380px) {
            .velora-login__form {
                padding-inline: 1.1rem;
            }
        }
    </style>

    <div class="velora-login">
        <section class="velora-login__story">
            <div class="velora-login__brand">VELORA</div>

            <div class="velora-login__message">
                <div class="velora-login__eyebrow">Beauty, curated with care</div>
                <h1>Thoughtful beauty. Beautifully managed.</h1>
                <p>Your private workspace to manage products, orders, inventory, and every detail behind the VELORA experience.</p>
            </div>

            <div class="velora-login__foot">THE VELORA ADMIN EXPERIENCE</div>
        </section>

        <section class="velora-login__form">
            <h2>Welcome back</h2>
            <p class="velora-login__form-intro">Sign in to continue to your store dashboard.</p>

            <x-filament-panels::form wire:submit="authenticate">
                {{ $this->form }}

                <x-filament-panels::form.actions
                    :actions="$this->getCachedFormActions()"
                    :full-width="$this->hasFullWidthFormActions()"
                />
            </x-filament-panels::form>

            <p class="velora-login__secure">Secure access · VELORA Administration</p>
        </section>
    </div>
</x-filament-panels::page.simple>
