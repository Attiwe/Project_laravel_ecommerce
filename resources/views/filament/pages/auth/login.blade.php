<x-filament-panels::page.simple>
    <style>
        :root {
            --velora-ink: #29251e;
            --velora-muted: #81796f;
            --velora-green: #5a9f25;
            --velora-cream: #fff3e9;
            --velora-paper: #f2e9df;
        }

        body:has(.velora-auth) {
            min-height: 100vh;
            overflow-x: hidden;
            background: #d7c9bc;
        }

        body:has(.velora-auth) .fi-simple-layout {
            min-height: 100vh;
            justify-content: stretch;
            padding: 0;
        }

        body:has(.velora-auth) .fi-simple-main-ctn {
            width: 100%;
            max-width: none;
            min-height: 100vh;
            padding: 0;
        }

        body:has(.velora-auth) .fi-simple-main {
            width: 100%;
            max-width: none;
            min-height: 100vh;
            padding: 0;
            overflow: hidden;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        body:has(.velora-auth) .fi-simple-header {
            display: none;
        }

        .velora-auth {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, 1.18fr) minmax(430px, .82fr);
            align-items: center;
            min-height: 100vh;
            padding: clamp(22px, 3.4vw, 48px);
            isolation: isolate;
            color: var(--velora-ink);
            background:
                radial-gradient(ellipse at 12% 18%, rgba(255,255,255,.22), transparent 35%),
                linear-gradient(120deg, #c9b9aa 0%, #ded0c4 52%, #c9b9aa 100%);
        }

        .velora-auth__visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-self: stretch;
            min-height: min(760px, calc(100vh - 96px));
            padding: clamp(12px, 2vw, 28px) clamp(12px, 3vw, 42px);
            overflow: hidden;
            border-radius: 22px;
            background:
                radial-gradient(ellipse at 18% 30%, rgba(255,245,230,.26), transparent 28%),
                radial-gradient(ellipse at 76% 75%, rgba(87,63,42,.22), transparent 34%),
                linear-gradient(145deg, #b8a696 0%, #d2c0b0 48%, #9e8977 100%);
        }

        .velora-auth__visual::before {
            position: absolute;
            inset: 0;
            z-index: -1;
            background-image:
                radial-gradient(rgba(255,255,255,.18) .7px, transparent .7px);
            background-size: 5px 5px;
            opacity: .22;
            content: "";
        }

        .velora-auth__brand {
            position: relative;
            z-index: 2;
            color: #fffaf2;
            font-family: Georgia, serif;
            font-size: clamp(1.35rem, 2vw, 1.8rem);
            font-weight: 700;
            letter-spacing: .04em;
            text-shadow: 0 2px 18px rgba(50,35,24,.16);
        }

        .velora-auth__copy {
            position: relative;
            z-index: 2;
            max-width: 620px;
            margin-block: auto;
            padding-block: 4rem;
        }

        .velora-auth__copy h1 {
            max-width: 620px;
            margin: 0;
            color: #fffaf2;
            font-family: Georgia, serif;
            font-size: clamp(3rem, 5.4vw, 5.8rem);
            font-weight: 700;
            letter-spacing: -.045em;
            line-height: .99;
            text-wrap: balance;
            text-shadow: 0 3px 24px rgba(48,34,24,.12);
        }

        .velora-auth__copy p {
            max-width: 440px;
            margin-top: 1.5rem;
            color: rgba(255,250,242,.94);
            font-size: clamp(1rem, 1.3vw, 1.2rem);
            line-height: 1.7;
            text-shadow: 0 2px 14px rgba(48,34,24,.12);
        }

        .velora-auth__plant {
            position: absolute;
            right: 2%;
            bottom: 0;
            z-index: 1;
            width: min(58%, 540px);
            height: auto;
            filter: drop-shadow(0 22px 24px rgba(57,39,24,.2));
            pointer-events: none;
        }

        .velora-auth__visual-foot {
            position: relative;
            z-index: 2;
            color: rgba(255,250,242,.8);
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .2em;
            text-transform: uppercase;
        }

        .velora-auth__panel-wrap {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: clamp(10px, 3vw, 42px);
        }

        .velora-auth__panel {
            width: min(100%, 470px);
            padding: clamp(2rem, 4vw, 3.5rem);
            border: 1px solid rgba(255,255,255,.7);
            border-radius: 26px;
            background: rgba(255, 244, 235, .97);
            box-shadow: 0 22px 70px rgba(66, 48, 34, .14);
        }

        .velora-auth__panel h2 {
            margin: 0;
            color: var(--velora-ink);
            font-family: Georgia, serif;
            font-size: clamp(1.8rem, 2.6vw, 2.25rem);
            font-weight: 500;
            letter-spacing: -.035em;
            text-align: center;
        }

        .velora-auth__intro {
            margin: .65rem 0 2.1rem;
            color: var(--velora-muted);
            font-size: .9rem;
            line-height: 1.65;
            text-align: center;
        }

        .velora-auth__panel .fi-fo-field-wrp-label {
            color: #51483e;
            font-size: .8rem;
            font-weight: 600;
        }

        .velora-auth__panel .fi-input-wrp {
            min-height: 3.15rem;
            border: 1px solid rgba(96, 79, 61, .08);
            border-radius: 12px;
            background: rgba(255,255,255,.92);
            box-shadow: 0 2px 8px rgba(70,50,30,.025);
        }

        .velora-auth__panel .fi-input-wrp:focus-within {
            border-color: rgba(90,159,37,.55);
            box-shadow: 0 0 0 3px rgba(90,159,37,.1);
        }

        .velora-auth__panel .fi-btn {
            min-height: 3.2rem;
            border-radius: 11px;
            background: var(--velora-green);
            font-weight: 700;
            box-shadow: 0 7px 16px rgba(75,139,30,.16);
        }

        .velora-auth__panel .fi-btn:hover {
            background: #4d8e1e;
        }

        .velora-auth__panel .fi-fo-field-wrp {
            margin-bottom: .25rem;
        }

        .velora-auth__secure {
            margin-top: 1.5rem;
            color: #958a7e;
            font-size: .72rem;
            text-align: center;
        }

        @media (max-width: 900px) {
            .velora-auth {
                grid-template-columns: minmax(0, 1fr) minmax(360px, .9fr);
                padding: 18px;
            }

            .velora-auth__visual {
                min-height: calc(100vh - 36px);
            }

            .velora-auth__panel-wrap {
                padding: 16px;
            }

            .velora-auth__panel {
                padding: 2rem 1.6rem;
            }
        }

        @media (max-width: 700px) {
            body:has(.velora-auth) .fi-simple-layout,
            body:has(.velora-auth) .fi-simple-main-ctn,
            body:has(.velora-auth) .fi-simple-main {
                min-height: 100vh;
            }

            .velora-auth {
                display: flex;
                flex-direction: column;
                justify-content: center;
                gap: 0;
                min-height: 100vh;
                padding: 12px;
            }

            .velora-auth__visual {
                min-height: 230px;
                flex: 0 0 auto;
                padding: 20px;
                border-radius: 18px 18px 0 0;
            }

            .velora-auth__copy {
                margin-block: 2.2rem 1rem;
                padding: 0;
            }

            .velora-auth__copy h1 {
                max-width: 390px;
                font-size: clamp(2.35rem, 9vw, 3.3rem);
            }

            .velora-auth__copy p,
            .velora-auth__visual-foot {
                display: none;
            }

            .velora-auth__plant {
                right: -2%;
                width: 43%;
                opacity: .9;
            }

            .velora-auth__panel-wrap {
                flex: 1 1 auto;
                padding: 0;
            }

            .velora-auth__panel {
                width: 100%;
                padding: 2rem 1.4rem;
                border-radius: 0 0 18px 18px;
                box-shadow: 0 18px 40px rgba(66,48,34,.1);
            }

            .velora-auth__intro {
                margin-bottom: 1.6rem;
            }
        }

        @media (max-width: 380px) {
            .velora-auth__panel {
                padding-inline: 1.1rem;
            }
        }

        @media (prefers-reduced-motion: no-preference) {
            .velora-auth__panel {
                animation: velora-panel-in .55s ease-out both;
            }

            @keyframes velora-panel-in {
                from { opacity: 0; transform: translateY(12px); }
                to { opacity: 1; transform: translateY(0); }
            }
        }
    </style>

    <main class="velora-auth">
        <section class="velora-auth__visual" aria-label="VELORA brand introduction">
            <div class="velora-auth__brand">VELORA</div>

            <div class="velora-auth__copy">
                <h1>Beauty begins with the little things.</h1>
                <p>Sign in and keep your store growing, one beautiful detail at a time.</p>
            </div>

            <div class="velora-auth__visual-foot">A little care. A lasting glow.</div>

            <svg class="velora-auth__plant" viewBox="0 0 520 470" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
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

        <section class="velora-auth__panel-wrap">
            <div class="velora-auth__panel">
                <h2>Log in to your account</h2>
                <p class="velora-auth__intro">Welcome back to VELORA. Enter your details to manage your store.</p>

                <x-filament-panels::form wire:submit="authenticate">
                    {{ $this->form }}
                    <x-filament-panels::form.actions :actions="$this->getCachedFormActions()" />
                </x-filament-panels::form>

                <p class="velora-auth__secure">Private workspace · VELORA Store Administration</p>
            </div>
        </section>
    </main>
</x-filament-panels::page.simple>
