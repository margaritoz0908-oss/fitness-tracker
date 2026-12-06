// Light/dark theme toggle. Load this in <head> so the theme is applied
// before the page paints. The choice is saved in the browser's localStorage;
// if nothing is saved, the visitor's system setting is used.
(function () {
    var theme = null;

    try {
        theme = localStorage.getItem('theme');
    } catch (error) {
        // Storage can be blocked; fall back to the system setting.
    }

    if (theme !== 'light' && theme !== 'dark') {
        theme = window.matchMedia
            && window.matchMedia('(prefers-color-scheme: dark)').matches
            ? 'dark' : 'light';
    }

    document.documentElement.setAttribute('data-theme', theme);

    document.addEventListener('DOMContentLoaded', function () {
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'theme-toggle';

        function render() {
            var dark = document.documentElement
                .getAttribute('data-theme') === 'dark';
            button.textContent = dark ? 'Light mode' : 'Dark mode';
            button.setAttribute('aria-pressed', dark ? 'true' : 'false');
        }

        button.addEventListener('click', function () {
            var next = document.documentElement
                .getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);

            try {
                localStorage.setItem('theme', next);
            } catch (error) {
                // Not saved, but the theme still changes for this page.
            }

            render();
        });

        render();
        document.body.appendChild(button);
    });
})();
