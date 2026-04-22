#!/bin/bash
service cron start
service fail2ban start
service ssh start
apachectl -D FOREGROUND
