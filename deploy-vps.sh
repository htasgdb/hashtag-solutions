#!/bin/bash
# ══════════════════════════════════════════════════════════════
# Hashtag Solutions — VPS Deployment Script
# Run on: root@102.209.118.236 (Ubuntu 22.04)
# ══════════════════════════════════════════════════════════════
#
# Prerequisites (already installed from core-engine setup):
#   - Node.js, PM2, Nginx, Git, Certbot
#
# Usage:
#   ssh root@102.209.118.236
#   bash deploy-vps.sh
#
# Port Allocation:
#   3000 — hashtag-core-engine (existing)
#   3001 — hashtag-solutions (this site)
#   3002 — command center / htasg.co.za (future)
# ══════════════════════════════════════════════════════════════

set -e

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

log_info()  { echo -e "${GREEN}[INFO]${NC} $1"; }
log_warn()  { echo -e "${YELLOW}[WARN]${NC} $1"; }
log_error() { echo -e "${RED}[ERROR]${NC} $1"; }

if [ "$EUID" -ne 0 ]; then
    log_error "Please run as root"
    exit 1
fi

echo ""
echo "════════════════════════════════════════════"
echo "  Hashtag Solutions — Deployment"
echo "  Domain: hashtag.solutions"
echo "  Port:   3001"
echo "════════════════════════════════════════════"
echo ""

# ── 1. Clone / Update Repository ──────────────────────────────
log_info "Step 1/5: Cloning repository..."
mkdir -p /root/apps
cd /root/apps

if [ -d "hashtag-solutions" ]; then
    log_warn "Directory exists — pulling latest..."
    cd hashtag-solutions
    git pull
else
    git clone https://github.com/htasgdb/hashtag-solutions.git
    cd hashtag-solutions
fi

log_info "Repository ready at /root/apps/hashtag-solutions"
echo ""

# ── 2. Create Production Environment ──────────────────────────
log_info "Step 2/5: Setting environment..."
cat > .env << 'EOF'
NODE_ENV=production
PORT=3001
EOF

log_info "Environment configured (PORT=3001)"
echo ""

# ── 3. Start with PM2 ─────────────────────────────────────────
log_info "Step 3/5: Starting with PM2..."

# Stop existing instance if running
pm2 delete hashtag-solutions 2>/dev/null || true

# Start using ecosystem config
pm2 start ecosystem.config.js

# Save PM2 config so it survives reboots
pm2 save

log_info "Application started on port 3001"
pm2 status
echo ""

# ── 4. Configure Nginx ─────────────────────────────────────────
log_info "Step 4/5: Configuring Nginx..."

cat > /etc/nginx/sites-available/hashtag-solutions << 'NGINX'
server {
    listen 80;
    server_name hashtag.solutions www.hashtag.solutions;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # Gzip
    gzip on;
    gzip_types text/plain text/css application/javascript application/json image/svg+xml;
    gzip_min_length 1000;

    location / {
        proxy_pass http://127.0.0.1:3001;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_cache_bypass $http_upgrade;
    }

    # Cache static assets
    location ~* \.(css|js|png|jpg|jpeg|gif|svg|ico|webp|woff|woff2)$ {
        proxy_pass http://127.0.0.1:3001;
        proxy_set_header Host $host;
        expires 7d;
        add_header Cache-Control "public, immutable";
    }
}
NGINX

# Enable site (don't remove core-engine!)
ln -sf /etc/nginx/sites-available/hashtag-solutions /etc/nginx/sites-enabled/

# Test config
nginx -t

# Reload
systemctl reload nginx

log_info "Nginx configured for hashtag.solutions"
echo ""

# ── 5. SSL Certificate ────────────────────────────────────────
log_info "Step 5/5: Setting up SSL..."

# Check if certbot is installed
if ! command -v certbot &> /dev/null; then
    log_info "Installing Certbot..."
    apt install -y certbot python3-certbot-nginx
fi

log_info "Requesting SSL certificate..."
log_warn "Make sure DNS A record points to 102.209.118.236 BEFORE this step!"
echo ""

read -p "Has DNS been configured? (y/n): " dns_ready
if [ "$dns_ready" = "y" ] || [ "$dns_ready" = "Y" ]; then
    certbot --nginx -d hashtag.solutions -d www.hashtag.solutions --non-interactive --agree-tos --email hashil@htasg.co.za
    log_info "SSL certificate installed!"
else
    log_warn "Skipping SSL — run this later after DNS propagation:"
    echo "  sudo certbot --nginx -d hashtag.solutions -d www.hashtag.solutions --agree-tos --email hashil@htasg.co.za"
fi

echo ""

# ── Done ──────────────────────────────────────────────────────
echo ""
echo "════════════════════════════════════════════"
echo -e "${GREEN}  DEPLOYMENT COMPLETE!${NC}"
echo "════════════════════════════════════════════"
echo ""
echo "  Port Map:"
echo "    3000 → hashtag-core-engine (Shopify app)"
echo "    3001 → hashtag.solutions   (company site)"
echo ""
echo "  URLs:"
echo "    http://hashtag.solutions  (after DNS)"
echo "    https://hashtag.solutions (after SSL)"
echo ""
echo "  Commands:"
echo "    pm2 status                — All processes"
echo "    pm2 logs hashtag-solutions — View logs"
echo "    pm2 restart hashtag-solutions — Restart"
echo ""
echo "  Update site:"
echo "    cd /root/apps/hashtag-solutions"
echo "    git pull && pm2 restart hashtag-solutions"
echo ""
