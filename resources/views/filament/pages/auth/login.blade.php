<x-filament-panels::page.simple>
    <style>
        :root {
            --velora-ink: #29251f;
            --velora-muted: #82796f;
            --velora-green: #5b982b;
            --velora-green-dark: #426f25;
            --velora-cream: #fff8f1;
        }

        body:has(.velora-login) {
            min-width: 320px;
            min-height: 100%;
            overflow-x: hidden;
            background: #e7ddd2;
        }

        body:has(.velora-login) .fi-simple-layout {
            display: block;
            min-height: 100svh;
            padding: 0;
        }

        body:has(.velora-login) .fi-simple-main-ctn {
            display: block;
            width: 100%;
            max-width: none;
            min-height: 100svh;
            padding: 0;
        }

        body:has(.velora-login) .fi-simple-main {
            width: 100%;
            max-width: none;
            min-height: 100svh;
            padding: 0;
            overflow: visible;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        body:has(.velora-login) .fi-simple-header {
            display: none;
        }

        .velora-login,
        .velora-login * {
            box-sizing: border-box;
        }

        .velora-login {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(350px, 440px);
            gap: clamp(24px, 4vw, 64px);
            align-items: stretch;
            width: 100%;
            min-height: 100svh;
            padding: clamp(20px, 3vw, 44px);
            color: var(--velora-ink);
            background:
                radial-gradient(ellipse at 8% 12%, rgba(255,255,255,.42), transparent 30%),
                linear-gradient(135deg, #d9cabe 0%, #c9b7a8 52%, #e5d9ce 100%);
        }

        .velora-login__story {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
            min-height: min(780px, calc(100svh - 40px));
            padding: clamp(24px, 4vw, 58px);
            overflow: hidden;
            isolation: isolate;
            border: 1px solid rgba(255,255,255,.24);
            border-radius: 28px;
            background:
                radial-gradient(ellipse at 12% 25%, rgba(255,246,231,.28), transparent 30%),
                radial-gradient(ellipse at 85% 80%, rgba(79,53,35,.28), transparent 34%),
                linear-gradient(145deg, #b6a292 0%, #cbb8a7 48%, #9d8877 100%);
            box-shadow: 0 24px 70px rgba(72,52,37,.12);
        }

        .velora-login__story::before {
            position: absolute;
            inset: 0;
            z-index: -1;
            background-image: radial-gradient(rgba(255,255,255,.2) .65px, transparent .65px);
            background-size: 5px 5px;
            opacity: .25;
            content: "";
        }

        .velora-login__brand {
            color: #fffaf3;
            font-family: Georgia, serif;
            font-size: clamp(1.25rem, 1.7vw, 1.65rem);
            font-weight: 700;
            letter-spacing: .1em;
            text-shadow: 0 2px 18px rgba(45,31,22,.18);
        }

        .velora-login__message {
            position: relative;
            z-index: 2;
            width: min(100%, 690px);
            margin-block: auto;
            padding-block: clamp(44px, 7vh, 90px);
        }

        .velora-login__eyebrow {
            margin-bottom: 18px;
            color: rgba(255,250,243,.86);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .22em;
            text-transform: uppercase;
        }

        .velora-login__message h1 {
            max-width: 680px;
            margin: 0;
            color: #fffaf3;
            font-family: Georgia, serif;
            font-size: clamp(3rem, 5.2vw, 5.8rem);
            font-weight: 600;
            letter-spacing: -.055em;
            line-height: .99;
            text-wrap: balance;
            text-shadow: 0 3px 24px rgba(48,34,24,.12);
        }

        .velora-login__message p {
            max-width: 430px;
            margin: 24px 0 0;
            color: rgba(255,250,243,.92);
            font-size: clamp(.98rem, 1.2vw, 1.12rem);
            line-height: 1.8;
        }

        .velora-login__plant {
            position: absolute;
            right: -2%;
            bottom: -2%;
            z-index: 1;
            width: min(48%, 470px);
            max-height: 58%;
            filter: drop-shadow(0 22px 24px rgba(57,39,24,.2));
            pointer-events: none;
        }

        .velora-login__story-foot {
            position: relative;
            z-index: 2;
            color: rgba(255,250,243,.8);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .2em;
            text-transform: uppercase;
        }

        .velora-login__form-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding: clamp(0px, 1.5vw, 20px);
        }

        .velora-login__form-card {
            width: 100%;
            max-width: 440px;
            padding: clamp(28px, 3.5vw, 48px);
            border: 1px solid rgba(255,255,255,.82);
            border-radius: 26px;
            background: rgba(255,248,241,.97);
            box-shadow: 0 24px 75px rgba(66,48,34,.14);
        }

        .velora-login__form-card h2 {
            margin: 0;
            color: var(--velora-ink);
            font-family: Georgia, serif;
            font-size: clamp(1.8rem, 2.3vw, 2.25rem);
            font-weight: 500;
            letter-spacing: -.04em;
            line-height: 1.2;
            text-align: center;
        }

        .velora-login__intro {
            margin: 12px 0 30px;
            color: var(--velora-muted);
            font-size: .9rem;
            line-height: 1.7;
            text-align: center;
        }

        .velora-login__form-card .fi-fo-field-wrp-label {
            color: #51483e;
            font-size: .8rem;
            font-weight: 600;
        }

        .velora-login__form-card .fi-input-wrp {
            min-height: 3.2rem;
            border: 1px solid rgba(96,79,61,.1);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(70,50,30,.025);
        }

        .velora-login__form-card .fi-input-wrp:focus-within {
            border-color: rgba(91,152,43,.62);
            box-shadow: 0 0 0 3px rgba(91,152,43,.11);
        }

        .velora-login__form-card .fi-btn {
            min-height: 3.25rem;
            border: 0;
            border-radius: 12px;
            background: var(--velora-green);
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(75,139,30,.18);
            transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
        }

        .velora-login__form-card .fi-btn:hover {
            background: var(--velora-green-dark);
            box-shadow: 0 10px 22px rgba(75,139,30,.22);
            transform: translateY(-1px);
        }

        .velora-login__form-card .fi-btn:focus-visible {
            outline: 3px solid rgba(91,152,43,.3);
            outline-offset: 3px;
        }

        .velora-login__secure {
            margin: 24px 0 0;
            color: #978d82;
            font-size: .72rem;
            line-height: 1.5;
            text-align: center;
        }

        @media (max-width: 1050px) {
            .velora-login {
                grid-template-columns: minmax(0, 1fr) minmax(320px, 390px);
                gap: 20px;
                padding: 20px;
            }

            .velora-login__story {
                padding: 30px;
            }

            .velora-login__message h1 {
                font-size: clamp(2.8rem, 5vw, 4.2rem);
            }

            .velora-login__form-wrap {
                padding: 0;
            }

            .velora-login__form-card {
                padding: 30px 24px;
            }
        }

        /* Tablet and narrow laptop: stack the brand panel above the form. */
        @media (max-width: 820px) {
            .velora-login {
                grid-template-columns: minmax(0, 1fr);
                align-content: center;
                gap: 0;
                width: min(100%, 680px);
                min-height: 100svh;
                margin-inline: auto;
                padding: clamp(14px, 3vw, 24px);
            }

            .velora-login__story {
                min-height: 260px;
                padding: 24px 28px;
                border-radius: 22px 22px 0 0;
                box-shadow: none;
            }

            .velora-login__message {
                width: min(75%, 500px);
                margin-block: 28px 12px;
                padding: 0;
            }

            .velora-login__message h1 {
                max-width: 520px;
                font-size: clamp(2.4rem, 6.5vw, 3.8rem);
            }

            .velora-login__message p {
                margin-top: 12px;
                font-size: .92rem;
            }

            .velora-login__plant {
                right: 0;
                width: min(37%, 260px);
                max-height: 78%;
            }

            .velora-login__story-foot {
                display: none;
            }

            .velora-login__form-wrap {
                padding: 0;
            }

            .velora-login__form-card {
                max-width: none;
                padding: clamp(28px, 5vw, 40px);
                border-radius: 0 0 22px 22px;
                box-shadow: 0 18px 48px rgba(66,48,34,.1);
            }
        }

        @media (max-width: 520px) {
            body:has(.velora-login) .fi-simple-layout,
            body:has(.velora-login) .fi-simple-main-ctn,
            body:has(.velora-login) .fi-simple-main {
                min-height: 100svh;
            }

            .velora-login {
                display: flex;
                flex-direction: column;
                justify-content: center;
                gap: 0;
                min-height: 100svh;
                padding: 12px;
            }

            .velora-login__story {
                min-height: 205px;
                flex: 0 0 auto;
                padding: 20px;
                border-radius: 18px 18px 0 0;
            }

            .velora-login__brand {
                font-size: 1.2rem;
            }

            .velora-login__message {
                width: 76%;
                margin-block: 25px 8px;
            }

            .velora-login__eyebrow {
                margin-bottom: 10px;
                font-size: .6rem;
            }

            .velora-login__message h1 {
                font-size: clamp(2.1rem, 9vw, 2.8rem);
                line-height: 1;
            }

            .velora-login__message p {
                display: none;
            }

            .velora-login__plant {
                right: -4%;
                bottom: -1%;
                width: 39%;
                max-height: 74%;
            }

            .velora-login__form-card {
                padding: 28px 22px 24px;
                border-radius: 0 0 18px 18px;
            }

            .velora-login__form-card h2 {
                font-size: 1.75rem;
            }

            .velora-login__intro {
                margin: 9px 0 24px;
                font-size: .84rem;
            }

            .velora-login__secure {
                margin-top: 18px;
            }
        }

        @media (max-width: 360px) {
            .velora-login {
                padding: 8px;
            }

            .velora-login__story {
                min-height: 185px;
                padding: 16px;
            }

            .velora-login__form-card {
                padding: 24px 16px 20px;
            }
        }

        @media (max-height: 680px) and (min-width: 521px) {
            .velora-login {
                min-height: 100svh;
                padding-block: 14px;
            }

            .velora-login__story {
                min-height: 0;
            }

            .velora-login__message {
                padding-block: 30px;
            }

            .velora-login__message h1 {
                font-size: clamp(2.4rem, 4.5vw, 4rem);
            }

            .velora-login__form-card {
                padding-block: 24px;
            }

            .velora-login__intro {
                margin-bottom: 18px;
            }
        }

        @media (prefers-reduced-motion: no-preference) {
            .velora-login__form-card {
                animation: velora-login-enter .45s ease-out both;
            }

            @keyframes velora-login-enter {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        }
    </style>

    <main class="velora-login">
        <section class="velora-login__story" aria-label="VELORA introduction">
            <div class="velora-login__brand">VELORA</div>

            <div class="velora-login__message">
                <div class="velora-login__eyebrow">Beauty, thoughtfully selected</div>
                <h1>Beauty begins with the little things.</h1>
                <p>Bring every detail of your store together — products, orders, and the experience your customers love.</p>
            </div>

            <div class="velora-login__story-foot">A little care. A lasting glow.</div>

            <svg class="velora-login__plant" viewBox="0 0 520 470" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <ellipse cx="278" cy="438" rx="208" ry="22" fill="#4B3424" fill-opacity=".22"/>
                <path d="M254 270C254 211 242 159 211 117" stroke="#365D2B" stroke-width="13" stroke-linecap="round"/>
                <path d="M257 270C262 202 298 151 345 126" stroke="#365D2B" stroke-width="13" stroke-linecap="round"/>
                <path d="M212 118C145 48 73 66 65 119C57 172 133 202 212 118Z" fill="#477F2C"/>
                <path d="M213 119C148 91 101 100 72 123" stroke="#83A957" stroke-width="5" stroke-linecap="round"/>
                <path d="M345 126C375 48 460 39 477 91C494 143 416 184 345 126Z" fill="#5D9636"/>
                <path d="M347 126C398 91 439 87 469 96" stroke="#A5C16C" stroke-width="5" stroke-linecap="round"/>
                <path d="M167 270H354L333 398C330 421 313 438 290 438H230C207 438 190 421 187 398L167 270Z" fill="#A84F25"/>
                <path d="M167 270C167 255 179 244 194 244H327C342 244 354 255 354 270V293H167V270Z" fill="#C16A36"/>
                <path d="M179 292H342L325 397C322 413 309 425 291 425H229C211 425 198 413 195 397L179 292Z" fill="#B65A2D"/>
                <path d="M190 307H331" stroke="#D58A54" stroke-width="7" stroke-linecap="round"/>
                <path d="M197 326H326" stroke="#8F4427" stroke-width="4" stroke-linecap="round" stroke-opacity=".65"/>
                <path d="M204 348H320" stroke="#D58A54" stroke-width="5" stroke-linecap="round" stroke-opacity=".8"/>
                <path d="M213 371H312" stroke="#8F4427" stroke-width="4" stroke-linecap="round" stroke-opacity=".55"/>
                <path d="M226 394H299" stroke="#D58A54" stroke-width="5" stroke-linecap="round" stroke-opacity=".7"/>
                <path d="M167 270C203 282 316 282 354 270" stroke="#E29B61" stroke-width="9" stroke-linecap="round"/>
            </svg>
        </section>

        <section class="velora-login__form-wrap">
            <div class="velora-login__form-card">
                <h2>Welcome back</h2>
                <p class="velora-login__intro">Sign in to your VELORA workspace and keep your store running beautifully.</p>

                <x-filament-panels::form wire:submit="authenticate">
                    {{ $this->form }}
                    <x-filament-panels::form.actions :actions="$this->getCachedFormActions()" />
                </x-filament-panels::form>

                <p class="velora-login__secure">Secure access · VELORA Store Administration</p>
            </div>
        </section>
    </main>
</x-filament-panels::page.simple>
