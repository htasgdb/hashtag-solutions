module.exports = {
  apps: [
    {
      name: 'hashtag-solutions',
      script: 'server.js',
      env: {
        NODE_ENV: 'production',
        PORT: 3001,
      },
      instances: 1,
      autorestart: true,
      max_memory_restart: '256M',
    },
  ],
};
