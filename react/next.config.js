const withPWA = require('next-pwa')({
  dest: 'public',
  register: true,
  skipWaiting: true,
  disable: process.env.NODE_ENV === 'development'
})

/** @type {import('next').NextConfig} */
const nextConfig = {
  reactStrictMode: true,
  swcMinify: true,
  images: {
    domains: ['localhost', 'your-api-domain.com'],
  },
  env: {
    API_BASE_URL: process.env.API_BASE_URL || 'http://localhost/calendario-cultural/api',
  }
}

module.exports = withPWA(nextConfig)