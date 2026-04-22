# For TryHackMe OVA: change to "FROM ubuntu:22.04" and remove the python3 symlink line
FROM python:3.12-slim

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y \
    apache2 \
    php \
    php-sqlite3 \
    libapache2-mod-php \
    openssh-server \
    fail2ban \
    sudo \
    cron \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN useradd -m -s /bin/bash magnus && echo 'magnus:Kn1ght_t0_e4!' | chpasswd

RUN rm -rf /var/www/html/*
COPY webapp/ /var/www/html/

COPY setup/init_db.php /tmp/init_db.php
COPY setup/gen_backup_sql.php /tmp/gen_backup_sql.php

RUN php /tmp/init_db.php && php /tmp/gen_backup_sql.php && rm /tmp/init_db.php /tmp/gen_backup_sql.php

RUN chown -R www-data:www-data /var/www/html/ && chmod -R 755 /var/www/html/

RUN printf '<Directory /var/www/html/db>\n    Require all denied\n</Directory>\n' \
    > /etc/apache2/conf-available/protect-db.conf && a2enconf protect-db

RUN printf '<Directory /var/www/html/backup>\n    Options +Indexes\n</Directory>\n' \
    > /etc/apache2/conf-available/backup-listing.conf && a2enconf backup-listing

RUN mkdir -p /var/www/html/admin && \
    printf '<Directory /var/www/html/admin>\n    Require all denied\n</Directory>\n' \
    > /etc/apache2/conf-available/protect-admin.conf && a2enconf protect-admin

RUN mkdir -p /opt/chessclub/backups && \
    printf 'import zipfile\nimport os\n\nsource_dir = "/var/www/html"\nbackup_file = "/opt/chessclub/backups/site_backup.zip"\n\nwith zipfile.ZipFile(backup_file, "w") as z:\n    for root, dirs, files in os.walk(source_dir):\n        for file in files:\n            z.write(os.path.join(root, file))\n\nprint("Backup complete.")\n' \
    > /opt/chessclub/backup.py && \
    chown root:root /opt/chessclub/backup.py && \
    chmod 644 /opt/chessclub/backup.py && \
    chown root:magnus /opt/chessclub && \
    chmod 775 /opt/chessclub && \
    chown root:root /opt/chessclub/backups && \
    chmod 755 /opt/chessclub/backups

RUN ln -sf /usr/local/bin/python3 /usr/bin/python3 || true

RUN echo 'magnus ALL=(root) NOPASSWD: /usr/bin/python3 /opt/chessclub/backup.py' \
    > /etc/sudoers.d/magnus && chmod 440 /etc/sudoers.d/magnus

RUN printf '#!/bin/bash\nfind /opt/chessclub/backups -name "*.zip" -mtime +7 -delete\n' \
    > /opt/chessclub/cleanup.sh && \
    chown root:root /opt/chessclub/cleanup.sh && \
    chmod 755 /opt/chessclub/cleanup.sh && \
    echo "*/5 * * * * root /opt/chessclub/cleanup.sh" >> /etc/crontab

RUN echo "THM{p4wn_t0_e4}" > /home/magnus/user.txt && \
    chown magnus:magnus /home/magnus/user.txt && \
    chmod 400 /home/magnus/user.txt

RUN echo "THM{ch3ckm4t3_k1ng_d0wn}" > /root/root.txt && \
    chmod 400 /root/root.txt

RUN mkdir -p /var/run/sshd

RUN printf '[sshd]\nenabled = true\nport = ssh\nfilter = sshd\nlogpath = /var/log/auth.log\nmaxretry = 5\nbantime = 300\n' \
    > /etc/fail2ban/jail.local

COPY setup/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 22 80

CMD ["/entrypoint.sh"]
