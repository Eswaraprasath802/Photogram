<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="Eswaraprasath" />
    <meta name="generator" content="Astro v7.4.8" />

    <title>Signup to Photogram</title>

    <script type="importmap">
        {
            "imports": {
                "@bootstrap": "../php/app/assets/dist/js/bootstrap.bundle.min.js"
            }
        }
    </script>

    <script src="/php/app/assets/js/color-modes.js"></script>

    <link
        href="/php/app/assets/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />

    <style>

        /* General layout */

        html,
        body {
            height: 100%;
        }

        .bd-placeholder-img {
            text-anchor: middle;
            -webkit-user-select: none;
            user-select: none;
            font-size: 1.125rem;
        }

        @media (width >= 768px) {
            .bd-placeholder-img-lg {
                font-size: 2.5rem;
            }
        }

        .b-example-divider {
            background-color: #0000001a;
            border: 1px solid #00000026;
            border-width: 1px 0;
            width: 100%;
            height: 3rem;
            box-shadow:
                inset 0 0.5em 1.5em #0000001a,
                inset 0 0.125em 0.5em #00000026;
        }

        .b-example-vr {
            flex-shrink: 0;
            width: 1.5rem;
            height: 100vh;
        }

        .bi {
            vertical-align: -0.125em;
            fill: currentColor;
        }

        .nav-scroller {
            z-index: 2;
            height: 2.75rem;
            position: relative;
            overflow-y: hidden;
        }

        .nav-scroller .nav {
            text-align: center;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            flex-wrap: nowrap;
            margin-top: -1px;
            padding-bottom: 1rem;
            display: flex;
            overflow-x: auto;
        }

        .bd-mode-toggle {
            z-index: 1500;
        }

        .bd-mode-toggle .bi {
            width: 1em;
            height: 1em;
        }

        .bd-mode-toggle .menu .active .bi {
            display: block !important;
        }

        .form-signin {
            width: 100%;
            max-width: 330px;
            padding: 1rem;
            margin: auto;
        }

        .form-signin .form-floating {
            position: relative;
        }

        .form-signin .form-floating:focus-within {
            z-index: 2;
        }

        .form-signin .form-floating > .form-control {
            height: calc(3.5rem + 2px);
            min-height: calc(3.5rem + 2px);
            line-height: 1.25;
        }
        /* Signup form */

        .form-signup {
            width: 100%;
            max-width: 330px;
            padding: 1rem;
            margin: auto;
        }

        .form-signup .form-floating {
            position: relative;
        }

        .form-signup .form-floating:focus-within {
            z-index: 2;
        }

        .form-signup .form-floating > .form-control {
            height: calc(3.5rem + 2px);
            min-height: calc(3.5rem + 2px);
            line-height: 1.25;
        }

    </style>
</head>
