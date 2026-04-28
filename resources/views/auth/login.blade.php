<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Abet CMS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
                    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
                    <!-- Compiled App CSS -->
                    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        :root {
            --color-white: #ffffff;
            --color-light: #f1f5f9;
            --color-black: #121212;
            --color-night: #001632;
            --color-red: #f44336;
            --color-blue: #1a73e8;
            --color-gray: #80868b;
            --color-grayish: #dadce0;
            --shadow-normal: 0 1px 3px 0 rgba(0, 0, 0, 0.1),
                0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-medium: 0 4px 6px -1px rgba(0, 0, 0, 0.1),
                0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-large: 0 10px 15px -3px rgba(0, 0, 0, 0.1),
                0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        *,
        *::before,
        *::after {
            padding: 0;
            margin: 0;
            box-sizing: inherit;
            list-style: none;
            list-style-type: none;
            text-decoration: none;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 1rem;
            font-weight: normal;
            line-height: 1.5;
            color: var(--color-black);
            background: var(--color-white);
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 80rem;
            min-height: 100vh;
            width: 100%;
            padding: 0 2rem;
            margin: 0 auto;
        }

        .wrapper {
            max-width: 28rem;
            width: 100%;
            margin: 2rem auto;
            padding: 2rem;
            border-radius: 0.25rem;
            color: var(--color-black);
            background: var(--color-white);
            box-shadow: var(--shadow-medium);
        }

        .heading {
            text-align: center;
            margin-bottom: 2rem;
        }

        .text {
            font-family: inherit;
            line-height: inherit;
            text-transform: unset;
            text-rendering: optimizeLegibility;
        }

        .text-large {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-black);
            margin-bottom: 0.5rem;
        }

        .text-normal {
            font-size: 1rem;
            font-weight: 400;
            color: var(--color-black);
        }

        .text-links {
            font-size: 1rem;
            font-weight: 400;
            color: var(--color-blue);
            text-decoration: none;
        }

        .text-links:hover {
            text-decoration: underline;
        }

        .form {
            width: 100%;
            height: auto;
            margin-top: 2rem;
        }

        .input-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .input-field {
            font-family: inherit;
            font-size: 1rem;
            font-weight: 400;
            line-height: inherit;
            width: 100%;
            height: auto;
            padding: 0.75rem 1.25rem;
            border: none;
            outline: none;
            border-radius: 2rem;
            color: var(--color-black);
            background: var(--color-light);
            text-transform: unset;
            text-rendering: optimizeLegibility;
        }

        .input-field:focus {
            background: var(--color-white);
            box-shadow: var(--shadow-normal);
        }

        .input-submit {
            font-family: inherit;
            font-size: 1rem;
            font-weight: 500;
            line-height: inherit;
            cursor: pointer;
            min-width: 40%;
            height: auto;
            padding: 0.65rem 1.25rem;
            border: none;
            outline: none;
            border-radius: 2rem;
            color: var(--color-white);
            background: var(--color-blue);
            box-shadow: var(--shadow-medium);
            text-transform: capitalize;
            text-rendering: optimizeLegibility;
            transition: all 0.3s ease;
        }

        .input-submit:hover {
            background: #1557b0;
            transform: translateY(-1px);
        }

        .input-submit:disabled {
            background: var(--color-gray);
            cursor: not-allowed;
            transform: none;
        }

        .logo {
            max-width: 80px;
            margin: 0 auto 1rem auto;
            display: block;
        }

        .company-name {
            font-size: 0.9rem;
            color: var(--color-gray);
            margin-bottom: 1rem;
            text-align: center;
        }

        .invalid-feedback {
            color: var(--color-red);
            font-size: 0.8rem;
            margin-top: 0.5rem;
            display: block;
        }

        .input-field.is-invalid {
            border: 2px solid var(--color-red);
            background: #fef2f2;
        }

        .footer-text {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid var(--color-grayish);
            color: var(--color-gray);
            font-size: 0.8rem;
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 1rem;
            }
            
            .wrapper {
                padding: 1.5rem;
            }
            
            .text-large {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <main class="main">
        <div class="container">
            <section class="wrapper">
                <div class="heading">
                    <img src="{{ url('images/abet.png') }}" alt="Logo" class="logo">
                    <h1 class="text text-large">Admin Login</h1>
                    <p class="company-name">Abet CMS</p>
                                </div>
                
                <form name="signin" class="form" method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="input-control">
                        <label for="email" class="input-label" hidden>Email Address</label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               class="input-field @error('email') is-invalid @enderror" 
                               placeholder="Email Address"
                               value="{{ old('email') }}" 
                               required 
                               autocomplete="email"
                               autofocus>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                            </div>
                    
                    <div class="input-control">
                        <label for="password" class="input-label" hidden>Password</label>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="input-field @error('password') is-invalid @enderror" 
                               placeholder="Password"
                               required
                               autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        </div>

                    <div class="input-control">
                        <label class="text text-normal">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="margin-right: 0.5rem;">
                            Remember Me
                        </label>
                        <input type="submit" name="submit" class="input-submit" value="Sign In">
                        </div>
                    </form>
                
                <div class="footer-text">
                    &copy; {{ date('Y') }} Abet CMS. All rights reserved.
                </div>
            </section>
        </div>
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 