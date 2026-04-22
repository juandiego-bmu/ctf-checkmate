# Checkmate CTF

A beginner CTF with a chess theme. You break into a poorly-built chess club website, find credentials, SSH in, and escalate to root through a Python import trick.

Recon > IDOR > SSH > Python library hijacking > root

## What's in here

```
ctf-checkmate/
├── Dockerfile              # Docker container build
├── webapp/                 # The vulnerable PHP app
│   ├── index.php
│   ├── login.php
│   ├── dashboard.php       # IDOR lives here
│   ├── players.php
│   ├── tournament.php
│   ├── logout.php
│   ├── robots.txt
│   └── static/style.css
├── setup/
│   ├── setup_vm.sh         # Bare metal / VirtualBox setup
│   ├── init_db.php         # Seeds the SQLite database
│   ├── gen_backup_sql.php  # Creates the "accidentally" exposed backup
│   └── entrypoint.sh       # Docker entrypoint
└── room/
    ├── room-description.md # Tasks, questions, answers
    └── writeup.md          # Full solution walkthrough
```

## Running it

### Docker (quickest way to try it)

```bash
cd ctf-checkmate
docker build -t checkmate-ctf .
docker run -d -p 2222:22 -p 8080:80 --name checkmate checkmate-ctf
```

Then:
- Web app at http://localhost:8080
- SSH: `ssh magnus@localhost -p 2222` (password in the writeup)

### VirtualBox VM

If you want an OVA instead:

1. Spin up a fresh Ubuntu 22.04 Server VM
2. Copy the files in:
   ```bash
   scp -r webapp/ user@VM_IP:/tmp/ctf-webapp/
   scp -r setup/ user@VM_IP:/tmp/ctf-setup/
   ```
3. Run the setup:
   ```bash
   sudo bash /tmp/ctf-setup/setup_vm.sh
   ```
4. Export as OVA from VirtualBox

## The attack chain at a glance

1. Port scan finds 22 and 80
2. Directory brute-force finds `/backup/db_backup.sql` with password hashes
3. Crack the weak hash, log in, and use an IDOR on the dashboard to read the admin's private notes (which contain his SSH password)
4. SSH in, grab user flag
5. `sudo -l` shows a Python backup script runnable as root. The script's directory is writable, so you drop a malicious `zipfile.py` and Python loads it instead of the standard library
6. Root shell, root flag

## Difficulty

Easy. Aimed at people doing their first few CTFs. No rabbit holes that require deep expertise, just curiosity and basic enumeration.
