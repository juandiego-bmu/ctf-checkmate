#!/bin/bash
set -e

echo "[*] Checkmate CTF - VM Setup Script"
echo "[*] Run this as root on a fresh Ubuntu 22.04 Server"

if [ "$EUID" -ne 0 ]; then
    echo "[-] Please run as root"
    exit 1
fi

# --- System updates ---
echo "[+] Updating system..."
apt-get update -qq
apt-get upgrade -y -qq

# --- Install packages ---
echo "[+] Installing Apache, PHP, SSH, fail2ban..."
apt-get install -y -qq apache2 php php-sqlite3 libapache2-mod-php openssh-server fail2ban python3 sudo

# --- Create user: magnus ---
echo "[+] Creating user 'magnus'..."
useradd -m -s /bin/bash magnus
echo 'magnus:Kn1ght_t0_e4!' | chpasswd

# --- Deploy web application ---
echo "[+] Deploying web application..."
rm -rf /var/www/html/*
cp -r /tmp/ctf-webapp/* /var/www/html/
chown -R www-data:www-data /var/www/html/
chmod -R 755 /var/www/html/

# --- Initialize database ---
echo "[+] Initializing database..."
php /tmp/ctf-setup/init_db.php

# --- Generate the backup SQL file (the one players will find) ---
echo "[+] Generating exposed backup file..."
php /tmp/ctf-setup/gen_backup_sql.php
chown www-data:www-data /var/www/html/backup/db_backup.sql

# --- Protect the actual database from direct download ---
cat > /etc/apache2/conf-available/protect-db.conf << 'APACHECONF'
<Directory /var/www/html/db>
    Require all denied
</Directory>
APACHECONF
a2enconf protect-db
# Enable directory listing for /backup/
cat > /etc/apache2/conf-available/backup-listing.conf << 'APACHECONF'
<Directory /var/www/html/backup>
    Options +Indexes
</Directory>
APACHECONF
a2enconf backup-listing

# --- Create admin directory (403 via Apache conf, no .htaccess needed) ---
mkdir -p /var/www/html/admin
cat > /etc/apache2/conf-available/protect-admin.conf << 'APACHECONF'
<Directory /var/www/html/admin>
    Require all denied
</Directory>
APACHECONF
a2enconf protect-admin

# --- Setup privilege escalation path ---
echo "[+] Setting up privilege escalation..."
mkdir -p /opt/chessclub/backups

cat > /opt/chessclub/backup.py << 'PYTHON'
import zipfile
import os

source_dir = "/var/www/html"
backup_file = "/opt/chessclub/backups/site_backup.zip"

with zipfile.ZipFile(backup_file, 'w') as z:
    for root, dirs, files in os.walk(source_dir):
        for file in files:
            z.write(os.path.join(root, file))

print("Backup complete.")
PYTHON

chown root:root /opt/chessclub/backup.py
chmod 644 /opt/chessclub/backup.py
chown root:magnus /opt/chessclub
chmod 775 /opt/chessclub
chown root:root /opt/chessclub/backups
chmod 755 /opt/chessclub/backups

# --- Sudoers entry for magnus ---
echo "[+] Configuring sudo for magnus..."
cat > /etc/sudoers.d/magnus << 'SUDOERS'
magnus ALL=(root) NOPASSWD: /usr/bin/python3 /opt/chessclub/backup.py
SUDOERS
chmod 440 /etc/sudoers.d/magnus

# --- Red herring cron job ---
echo "[+] Setting up red herring cron..."
cat > /opt/chessclub/cleanup.sh << 'CLEANUP'
#!/bin/bash
find /opt/chessclub/backups -name "*.zip" -mtime +7 -delete
CLEANUP
chown root:root /opt/chessclub/cleanup.sh
chmod 755 /opt/chessclub/cleanup.sh
echo "*/5 * * * * root /opt/chessclub/cleanup.sh" >> /etc/crontab

# --- Plant flags ---
echo "[+] Planting flags..."
echo "THM{p4wn_t0_e4}" > /home/magnus/user.txt
chown magnus:magnus /home/magnus/user.txt
chmod 400 /home/magnus/user.txt

echo "THM{ch3ckm4t3_k1ng_d0wn}" > /root/root.txt
chmod 400 /root/root.txt

# --- Configure fail2ban for SSH ---
echo "[+] Configuring fail2ban..."
cat > /etc/fail2ban/jail.local << 'F2B'
[sshd]
enabled = true
port = ssh
filter = sshd
logpath = /var/log/auth.log
maxretry = 5
bantime = 300
F2B
systemctl enable fail2ban
systemctl restart fail2ban

# --- Restart services ---
echo "[+] Restarting services..."
systemctl enable apache2
systemctl restart apache2
systemctl enable ssh
systemctl restart ssh

# --- Cleanup ---
echo "[+] Cleaning up..."
rm -rf /tmp/ctf-webapp /tmp/ctf-setup
apt-get clean
history -c

echo ""
echo "[+] ============================================"
echo "[+]  Checkmate CTF VM setup complete!"
echo "[+]  Ports open: 22 (SSH), 80 (HTTP)"
echo "[+]  User flag:  /home/magnus/user.txt"
echo "[+]  Root flag:  /root/root.txt"
echo "[+] ============================================"
