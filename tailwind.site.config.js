/** Public-site Tailwind build (separate from the Breeze/Vite one used by login + profile pages).
 *  Build:  npm run build:site   ->  public/assets/css/site.css  (committed, no build step on Vercel) */
module.exports = {
    content: [
        './resources/views/layouts/site.blade.php',
        './resources/views/includes/site/**/*.blade.php',
        './resources/views/components/icon.blade.php',
        './resources/views/welcome.blade.php',
        './resources/views/aboutus.blade.php',
        './resources/views/contact.blade.php',
        './resources/views/errors/404.blade.php',
        './resources/views/programs/index.blade.php',
        './resources/views/programs/show.blade.php',
        './resources/views/announcements/index.blade.php',
        './resources/views/announcements/show.blade.php',
        './resources/views/executives/index.blade.php',
        './resources/views/galleries/index.blade.php',
        './resources/views/leaders/index.blade.php',
        './resources/views/vendor/pagination/site.blade.php',
        './resources/views/checkin/**/*.blade.php',
        './resources/views/errors/*.blade.php',
        // admin
        './resources/views/layouts/admin.blade.php',
        './resources/views/layouts/guest.blade.php',
        './resources/views/auth/**/*.blade.php',
        './resources/views/includes/admin/**/*.blade.php',
        './resources/views/components/*.blade.php',
        './resources/views/components/admin/**/*.blade.php',
        './resources/views/dashboard.blade.php',
        './resources/views/profile/**/*.blade.php',
        './resources/views/{audit,superadmin,activities,birthdays,faqs,secretaries,admin,admin_year,templates,subscribers,attendance,developer,messages,gifts}/**/*.blade.php',
        './resources/views/{announcements,programs,galleries,leaders,executives}/{create,edit}.blade.php',
        './resources/views/pages/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    50: '#f3f3fb', 100: '#e5e6f6', 200: '#cbcdec', 300: '#a5a8de', 400: '#7a7ecb',
                    500: '#5659b6', 600: '#41439b', 700: '#303281', 800: '#25276a', 900: '#1a1c4f', 950: '#0e1031',
                },
                cross: { 500: '#dc2f2f', 600: '#c22022', 700: '#a11a1c' },
                gold: { 200: '#f8e3a3', 300: '#f3d27a', 400: '#ecbf4b', 500: '#d9a528', 600: '#b8841a' },
                paper: '#faf8f3',
            },
            fontFamily: {
                sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                display: ['Fraunces', 'Georgia', 'serif'],
            },
            keyframes: {
                kenburns: { '0%': { transform: 'scale(1)' }, '100%': { transform: 'scale(1.08)' } },
            },
            animation: { kenburns: 'kenburns 18s ease-in-out infinite alternate' },
        },
    },
    plugins: [],
};
