<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ashima Jain Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/hero.css') }}">
</head>
<body>   
    <!-- Navigation Header -->
    <nav class="main-nav">
        <div class="nav-inner">
            <div class="nav-logo">
            <!-- <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/WordPress_blue_logo.svg" alt="Logo" /> -->
            <span><a class="work-view" href="/">Ashima Jain</a></span>
            </div>
            <ul class="nav-links">
            <li><a href="#about">About</a></li>
            <li><a href="#work">Work</a></li>
            <li><a href="#contact">Contact</a></li>
            </ul>
            <button class="nav-toggle" aria-label="Open menu">
            <span></span><span></span><span></span>
            </button>
        </div>
        <div class="nav-overlay" tabindex="-1">
            <button class="nav-close" aria-label="Close menu">&times;</button>
            <ul>
            <li><a href="#about">About</a></li>
            <li><a href="#work">Work</a></li>
            <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="main-footer">
        <div class="footer-inner">
            <div class="footer-left">
            &copy; 2025 Ashima Jain. All rights reserved.
            </div>
            <div class="footer-right">
            <a href="https://www.linkedin.com/in/ashima-j-8b167a18b/" target="_blank" aria-label="LinkedIn" class="footer-social">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"  width="24" height="24" viewBox="0 0 24 24"><path fill="#FFFFFF" d="M21,21H17V14.25C17,13.19 15.81,12.31 14.75,12.31C13.69,12.31 13,13.19 13,14.25V21H9V9H13V11C13.66,9.93 15.36,9.24 16.5,9.24C19,9.24 21,11.28 21,13.75V21M7,21H3V9H7V21M5,3A2,2 0 0,1 7,5A2,2 0 0,1 5,7A2,2 0 0,1 3,5A2,2 0 0,1 5,3Z" /></svg>
            </a>
            
            <a href="mailto:ashimajain3004@gmail.com" aria-label="Email" class="footer-social">
                <svg width="40" height="40" viewBox="0 0 70 54" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0)">
                    <path d="M47.923 16.6154H22.0769C20.723 16.6154 19.6154 17.723 19.6154 19.0769V36.3077C19.6154 36.9846 19.923 37.6 20.3538 38.0923L31.6154 27.6923L20.3538 38.0923C20.7846 38.523 21.4 38.7692 22.0769 38.7692H47.923C48.6 38.7692 49.2154 38.523 49.6461 38.0923L38.3846 27.6923L49.5846 38.0923C50.0769 37.6615 50.323 37.0461 50.323 36.3077V19.0769C50.3846 17.723 49.2769 16.6154 47.923 16.6154Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M36.6 29.3538L49.6461 17.2923C49.2154 16.8615 48.6 16.6154 47.9231 16.6154H22.0769C21.4 16.6154 20.7846 16.8615 20.3538 17.2923L33.3384 29.2923C34.3231 30.1538 35.6769 30.1538 36.6 29.3538Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                </svg> 
            </a>

            <a href="https://wa.me/919667389093" target="_blank" aria-label="WhatsApp" class="footer-social">
                <svg  width="34" height="34" viewBox="0 0 32 32" class="whatsapp-icon"><path d=" M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.746.315-.688.645-1.032 1.318-1.06 2.264v.114c-.015.99.472 1.977 1.017 2.78 1.23 1.82 2.506 3.41 4.554 4.34.616.287 2.035.888 2.722.888.817 0 2.15-.515 2.478-1.318.13-.33.244-.73.244-1.088 0-.058 0-.144-.03-.215-.1-.172-2.434-1.39-2.678-1.39zm-2.908 7.593c-1.747 0-3.48-.53-4.942-1.49L7.793 24.41l1.132-3.337a8.955 8.955 0 0 1-1.72-5.272c0-4.955 4.04-8.995 8.997-8.995S25.2 10.845 25.2 15.8c0 4.958-4.04 8.998-8.998 8.998zm0-19.798c-5.96 0-10.8 4.842-10.8 10.8 0 1.964.53 3.898 1.546 5.574L5 27.176l5.974-1.92a10.807 10.807 0 0 0 16.03-9.455c0-5.958-4.842-10.8-10.802-10.8z" fill-rule="evenodd"></path></svg>
            </a>
            </div>
        </div>
    </footer>


    <script src="{{ asset('js/hero.js') }}"></script>

</body>
</html>
