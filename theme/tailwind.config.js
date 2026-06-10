/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./**/*.php'],
  theme: {
    extend: {
      colors: {
        'tm-bg':     '#EDEAE4',
        'tm-card':   '#FFFFFF',
        'tm-text':   '#2D3A4A',
        'tm-muted':  '#6B7A8D',
        'tm-accent': '#4A6FA5',
        'tm-green':  '#5A8A6A',
        'tm-gold':   '#B8965A',
        'tm-border': '#D8D3CA',
        'tm-tag':    '#EAF0F6',
      },
      typography: () => ({
        DEFAULT: {
          css: {
            color: '#2D3A4A',
            maxWidth: 'none',
            a: { color: '#4A6FA5' },
            'h2, h3, h4': { color: '#2D3A4A', fontWeight: '800' },
            blockquote: {
              borderLeftColor: '#4A6FA5',
              backgroundColor: '#EAF0F6',
              color: '#6B7A8D',
              borderRadius: '0 8px 8px 0',
              padding: '12px 20px',
              fontStyle: 'italic',
            },
            'blockquote p:first-of-type::before': { content: 'none' },
            'blockquote p:last-of-type::after':   { content: 'none' },
            code: {
              backgroundColor: '#2D3A4A',
              color: '#E2E8F0',
              padding: '2px 7px',
              borderRadius: '5px',
              fontSize: '0.9em',
              fontWeight: '400',
            },
            'code::before': { content: 'none' },
            'code::after':  { content: 'none' },
            strong: { color: '#2D3A4A' },
          },
        },
      }),
    },
  },
  plugins: [require('@tailwindcss/typography')],
}
