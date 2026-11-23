<style>
    .k-app {
        --k-ink: #344054;
        --k-muted: #667085;
        --k-line: #d9dee7;
        min-height: 100dvh;
        margin: 0;
        background: #F4F6FA;
        color: var(--k-ink);
        font-family: 'Inter Variable', Inter, sans-serif;
        font-size: 16px;
        line-height: 1.5;
        color-scheme: light
    }

    .k-app * {
        box-sizing: border-box
    }

    .k-app ::selection {
        background: #d7e0ed;
        color: #253247
    }

    .k-app a {
        text-underline-offset: 4px
    }

    .k-app :focus-visible {
        outline: 3px solid #4773ae;
        outline-offset: 4px
    }

    .k-app button,
    .k-app input,
    .k-app select,
    .k-app textarea {
        font: inherit
    }

    .k-app input,
    .k-app textarea {
        caret-color: #344054
    }

    .k-app h1,
    .k-app h2,
    .k-app p {
        margin: 0
    }

    .k-app h1 {
        font-size: clamp(1.65rem, 4vw, 2rem);
        line-height: 1.2;
        letter-spacing: -.035em;
        font-weight: 700;
        text-wrap: balance
    }

    .k-app h2 {
        font-size: 1.1rem;
        line-height: 1.4;
        font-weight: 700;
        letter-spacing: -.02em
    }

    .k-header {
        background: #fff;
        border-bottom: 1px solid var(--k-line);
        padding: 18px 20px
    }

    .k-header-inner {
        max-width: 960px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px
    }

    .k-brand {
        display: flex;
        gap: 10px;
        align-items: center;
        color: var(--k-ink);
        text-decoration: none;
        min-width: 0
    }

    .k-brand-mark {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: #344054;
        color: white;
        border-radius: 12px
    }

    .k-brand strong {
        display: block;
        font-size: 14px;
        line-height: 1.3
    }

    .k-brand small {
        display: block;
        font-size: 12px;
        color: var(--k-muted);
        margin-top: 2px
    }

    .k-icon {
        width: 22px;
        height: 22px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0
    }

    .k-logout {
        display: flex;
        align-items: center;
        gap: 7px;
        min-height: 44px;
        padding: 9px 10px;
        border: 1px solid var(--k-line);
        border-radius: 9px;
        background: white;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer
    }

    .k-main {
        max-width: 1000px;
        margin: 0 auto;
        padding: 28px 20px calc(112px + env(safe-area-inset-bottom))
    }

    .k-page-head {
        margin-bottom: 24px
    }

    .k-person {
        margin-bottom: 10px !important;
        color: var(--k-muted);
        font-size: 13px
    }

    .k-subtitle {
        margin-top: 10px !important;
        color: var(--k-muted);
        font-size: 14px;
        max-width: 65ch
    }

    .k-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 20;
        border-top: 1px solid var(--k-line);
        background: #fff;
        padding: 8px max(12px, env(safe-area-inset-right)) calc(8px + env(safe-area-inset-bottom)) max(12px, env(safe-area-inset-left));
        box-shadow: 0 -4px 20px #34405408
    }

    .k-nav-inner {
        max-width: 540px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px
    }

    .k-nav-link {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 4px;
        min-height: 58px;
        padding: 6px 4px;
        border-radius: 10px;
        text-decoration: none;
        color: #667085;
        font-size: 11px;
        font-weight: 600
    }

    .k-nav-link[aria-current=page] {
        background: #344054;
        color: #fff
    }

    .k-nav-link:active {
        background: #e7ebf1;
        color: #344054
    }

    .k-notice {
        border: 1px solid #a8d1b5;
        background: #edf7f0;
        color: #245b37;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 22px;
        font-size: 14px
    }

    .k-warning {
        border-color: #e2c795;
        background: #fff8e8;
        color: #73501e
    }

    .k-surface {
        background: white;
        border: 1px solid var(--k-line);
        border-radius: 14px;
        overflow: hidden
    }

    .k-section {
        padding: 22px
    }

    .k-list-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px
    }

    .k-count {
        font-size: 13px;
        color: var(--k-muted);
        font-variant-numeric: tabular-nums
    }

    .k-task {
        padding: 20px;
        border-bottom: 1px solid #e6e9ef
    }

    .k-task:last-child {
        border-bottom: 0
    }

    .k-task-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px
    }

    .k-resi {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .01em;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums
    }

    .k-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #eef3fa;
        color: #31528f;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 11px;
        white-space: nowrap;
        font-weight: 600
    }

    .k-task-body {
        display: flex;
        align-items: flex-start;
        gap: 12px
    }

    .k-task-body>.k-icon {
        margin-top: 3px;
        color: #667085
    }

    .k-task-name {
        font-weight: 650;
        overflow-wrap: anywhere
    }

    .k-task-address {
        font-size: 14px;
        color: var(--k-muted);
        margin-top: 4px !important;
        overflow-wrap: anywhere;
        max-width: 60ch
    }

    .k-task-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px
    }

    .k-money {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere
    }

    .k-money small {
        font-size: 12px;
        font-weight: 400;
        color: var(--k-muted);
        display: block;
        margin-bottom: 3px
    }

    .k-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        border: 1px solid #344054;
        border-radius: 9px;
        background: #344054;
        padding: 11px 17px;
        color: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer
    }

    .k-button-secondary {
        background: white;
        border-color: var(--k-line);
        color: #344054
    }

    .k-button:active {
        transform: translateY(1px)
    }

    .k-button:disabled {
        opacity: .5;
        cursor: wait
    }

    .k-button-wide {
        width: 100%
    }

    .k-empty {
        padding: 42px 24px;
        text-align: center
    }

    .k-empty .k-icon {
        width: 34px;
        height: 34px;
        margin: 0 auto 16px;
        color: #667085
    }

    .k-empty p {
        font-size: 14px;
        color: var(--k-muted);
        max-width: 40ch;
        margin: 8px auto 0
    }

    .k-pagination {
        margin-top: 24px
    }

    .k-pagination a,
    .k-pagination span[aria-current] {
        min-height: 44px
    }

    .k-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 44px;
        font-size: 14px;
        color: #344054;
        margin-bottom: 12px;
        text-decoration: none
    }

    .k-detail-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px
    }

    .k-detail {
        display: grid;
        gap: 22px;
        margin: 0
    }

    .k-detail dt {
        color: var(--k-muted);
        font-size: 13px;
        margin-bottom: 4px
    }

    .k-detail dd {
        margin: 0;
        font-size: 16px;
        overflow-wrap: anywhere
    }

    .k-phone {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 44px;
        font-weight: 600;
        color: #344054
    }

    .k-address {
        line-height: 1.65;
        max-width: 60ch
    }

    .k-cod-panel {
        background: #f4f6fa;
        padding: 18px;
        border-radius: 10px;
        margin-top: 24px
    }

    .k-cod-panel p {
        color: var(--k-muted);
        font-size: 13px
    }

    .k-cod-panel strong {
        display: block;
        font-size: 26px;
        letter-spacing: -.03em;
        font-variant-numeric: tabular-nums;
        margin: 4px 0 6px
    }

    .k-divider {
        height: 1px;
        background: #e6e9ef;
        margin: 24px 0
    }

    .k-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 24px
    }

    .k-actions>* {
        flex: 1
    }

    .k-form {
        display: grid;
        gap: 24px
    }

    .k-field label,
    .k-field legend {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px
    }

    .k-field input:not([type=radio]),
    .k-field textarea,
    .k-field select {
        width: 100%;
        min-height: 48px;
        border: 1px solid #c4ccd8;
        border-radius: 9px;
        background: #fff;
        padding: 12px 13px;
        color: #344054
    }

    .k-field input::placeholder,
    .k-field textarea::placeholder {
        color: #667085
    }

    .k-field textarea {
        resize: vertical
    }

    .k-field [aria-invalid=true] {
        border-color: #b42318 !important
    }

    .k-hint {
        margin-top: 7px !important;
        color: #667085;
        font-size: 13px;
        line-height: 1.6
    }

    .k-error {
        margin-top: 7px !important;
        color: #b42318;
        font-size: 13px
    }

    .k-result-options {
        display: grid;
        gap: 10px
    }

    .k-choice {
        display: flex !important;
        align-items: flex-start;
        gap: 12px;
        margin: 0 !important;
        border: 1px solid #c4ccd8;
        border-radius: 10px;
        padding: 15px;
        min-height: 64px;
        cursor: pointer
    }

    .k-choice:has(input:checked) {
        border-color: #344054;
        background: #f4f6fa;
        box-shadow: inset 0 0 0 1px #344054
    }

    .k-choice input {
        width: 19px;
        height: 19px;
        accent-color: #344054;
        margin-top: 3px;
        flex-shrink: 0
    }

    .k-choice span {
        font-size: 14px
    }

    .k-choice small {
        display: block;
        font-weight: 400;
        color: #667085;
        font-size: 12px;
        margin-top: 3px
    }

    .k-form fieldset {
        border: 0;
        padding: 0;
        margin: 0;
        min-width: 0
    }

    .k-summary {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        background: #f4f6fa;
        border-radius: 10px;
        margin-bottom: 24px
    }

    .k-summary p {
        font-size: 13px;
        color: #667085;
        margin-top: 3px
    }

    .k-cod-total {
        padding: 24px;
        margin-bottom: 28px;
        background: #344054;
        color: #fff;
        border-radius: 14px
    }

    .k-cod-total>p {
        font-size: 14px;
        color: #e4e8ef
    }

    .k-cod-total strong {
        display: block;
        font-size: clamp(2rem, 7vw, 2.6rem);
        line-height: 1.2;
        letter-spacing: -.035em;
        margin: 10px 0 18px;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums
    }

    .k-cod-total .k-cod-explain {
        font-size: 13px;
        line-height: 1.7;
        max-width: 64ch;
        border-top: 1px solid #7b8798;
        padding-top: 16px
    }

    .k-cod-row {
        padding: 18px 20px;
        display: grid;
        gap: 14px;
        border-bottom: 1px solid #e6e9ef
    }

    .k-cod-row:last-child {
        border-bottom: 0
    }

    .k-cod-row .k-task-name {
        font-size: 14px;
        margin-top: 5px
    }

    .k-cod-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px
    }

    .k-badge-settled {
        background: #edf7f0;
        color: #245b37
    }

    .k-cod-date {
        font-size: 12px;
        color: #667085
    }

    .k-auth {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 100dvh;
        padding: 32px 20px calc(32px + env(safe-area-inset-bottom))
    }

    .k-auth-brand {
        justify-content: center;
        margin-bottom: 30px
    }

    .k-auth-panel {
        width: 100%;
        max-width: 420px;
        margin: 0 auto;
        background: white;
        border: 1px solid var(--k-line);
        border-radius: 16px;
        padding: 28px 24px;
        box-shadow: 0 10px 30px #34405406
    }

    .k-auth-panel h1 {
        font-size: 25px
    }

    .k-auth-panel .k-form {
        margin-top: 28px
    }

    .k-auth-footer {
        font-size: 12px;
        color: #667085;
        text-align: center;
        margin-top: 22px
    }

    .k-auth-footer a {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        color: #344054
    }

    .k-password-content {
        max-width: 560px
    }

    .k-auth-heading {
        margin-bottom: 24px
    }

    .k-table-head {
        display: none
    }

    @media(min-width:640px) {
        .k-main {
            padding-top: 38px
        }

        .k-section {
            padding: 28px
        }

        .k-detail {
            grid-template-columns: 1fr 1fr
        }

        .k-detail-wide {
            grid-column: 1/-1
        }

        .k-task {
            padding: 24px
        }

        .k-task-foot {
            margin-top: 0
        }

        .k-task-content {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 24px
        }

        .k-task-foot {
            gap: 28px
        }

        .k-auth-panel {
            padding: 32px
        }

        .k-cod-row {
            grid-template-columns: 1fr 1fr;
            align-items: center
        }

        .k-cod-meta {
            justify-content: space-between
        }

        .k-header {
            padding: 20px 28px
        }

        .k-nav-link {
            font-size: 12px
        }

        .k-bottom-nav {
            padding-top: 10px;
            padding-bottom: calc(10px + env(safe-area-inset-bottom))
        }
    }

    @media(hover:hover) {
        .k-button:hover {
            background: #253247
        }

        .k-button-secondary:hover,
        .k-logout:hover {
            background: #eef1f6;
            color: #344054
        }

        .k-nav-link:not([aria-current]):hover {
            background: #f0f2f6
        }

        .k-phone:hover,
        .k-back:hover {
            text-decoration: underline
        }
    }

    @media(prefers-reduced-motion:no-preference) {

        .k-main,
        .k-auth-panel {
            animation: k-appear .3s cubic-bezier(.16, 1, .3, 1) both
        }

        @keyframes k-appear {
            from {
                transform: translateY(6px)
            }

            to {
                transform: translateY(0)
            }
        }
    }
</style>
