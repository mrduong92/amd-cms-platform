/**
 * Cấu hình Tailwind của WEBSITE KHÁCH (giao diện Mixiang). Build ra public/css/site.css:
 *   npm run build:site
 * Đã build sẵn và commit kèm repo nên deploy không cần Node. Chỉ cần build lại khi sửa class Tailwind trong resources/views/frontend.
 */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'brand': '#0F4C81',
        'brand-dark': '#0A3A64',
        'brand-soft': '#F4F8FB',
        'primary': '#1261A6',
        'on-primary': '#FFFFFF',
        'primary-hover': '#126DA6',
        'primary-container': '#D5E7F2',
        'on-primary-container': '#0E1116',
        'secondary': '#2A95BF',
        'on-secondary': '#242424',
        'accent-light': '#73C6D9',
        'surface': '#FFFFFF',
        'on-surface': '#0E1116',
        'surface-container-low': '#F1F6FA',
        'surface-container': '#D5E7F2',
        'on-surface-variant': '#5B6670',
        'outline': '#8C9198',
        'outline-variant': '#D5E7F2',
        'success': '#1B7A4B',
        'on-success': '#FFFFFF',
        'error': '#BA1A1A',
        'on-error': '#FFFFFF',
      },
      borderRadius: {
        'sm': '8px',
        'DEFAULT': '12px',
        'md': '16px',
        'lg': '20px',
        'xl': '24px',
        '2xl': '28px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section-sm': '48px',
        'section': '80px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
        'headline': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
        'title': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
        'body': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
        'label': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['50.4px', { lineHeight: '56.4px', letterSpacing: '-0.025em', fontWeight: '800' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.02em', fontWeight: '800' }],
        'headline-lg': ['38.4px', { lineHeight: '46px', letterSpacing: '-0.02em', fontWeight: '800' }],
        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.02em', fontWeight: '800' }],
        'headline-md': ['20.8px', { lineHeight: '27px', letterSpacing: '-0.015em', fontWeight: '800' }],
        'title-md': ['18px', { lineHeight: '24px', letterSpacing: '-0.02em', fontWeight: '700' }],
        'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
        'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
        'label-lg': ['15px', { lineHeight: '20px', fontWeight: '600' }],
        'label-md': ['14px', { lineHeight: '20px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', fontWeight: '600' }],
      },
      transitionDuration: {
        'state-change': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
      },
    },
  },
};

module.exports = {
  ...globalThis.tailwind.config,
  content: ['./resources/views/frontend/**/*.blade.php', './app/**/*.php', './config/mixiang.php'],
  plugins: [require('@tailwindcss/forms'), require('@tailwindcss/container-queries')],
};
