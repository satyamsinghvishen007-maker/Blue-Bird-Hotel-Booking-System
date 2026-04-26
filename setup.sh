#!/bin/bash

echo "🚀 Starting Hotel Management System Setup..."

# Update system
echo "📦 Updating packages..."
sudo apt update && sudo apt upgrade -y

# Install Apache, PHP, MySQL
echo "🔧 Installing Apache, PHP, MySQL..."
sudo apt install apache2 php libapache2-mod-php mysql-server php-mysql unzip -y

# Start services
echo "▶️ Starting services..."
sudo systemctl start apache2
sudo systemctl start mysql

# Enable services on boot
sudo systemctl enable apache2
sudo systemctl enable mysql

# Set MySQL root password (optional skip)
echo "⚠️ Run secure installation (recommended)"
sudo mysql_secure_installation

# Create database and table
echo "🗄️ Setting up database..."

sudo mysql -u root <<EOF
CREATE DATABASE IF NOT EXISTS hotel_db;
USE hotel_db;

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    room_type VARCHAR(50),
    check_in DATE,
    check_out DATE,
    amount DECIMAL(10,2),
    payment_status VARCHAR(20) DEFAULT 'Pending'
);
EOF

# Move project files
echo "📁 Moving project to /var/www/html..."

sudo rm -rf /var/www/html/*
sudo cp -r ./* /var/www/html/

# Set permissions
sudo chown -R www-data:www-data /var/www/html
sudo chmod -R 755 /var/www/html

# Restart Apache
sudo systemctl restart apache2

echo "✅ Setup Complete!"
echo "🌐 Open in browser: http://localhost"