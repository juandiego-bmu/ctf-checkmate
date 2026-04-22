# Checkmate

Difficulty: Easy | Category: Web exploitation, privesc | OS: Linux

Tags: nmap, gobuster, IDOR, SSH, Python, privilege escalation

---

## Room description

A local chess club put up a website so members can check tournament brackets and manage their profiles. The club president, Magnus, built the whole thing himself over a weekend. It shows.

Enumerate, exploit, get in, get root.

Prerequisites: basic Linux, nmap, some web fundamentals

---

## Task 1 - Opening moves (recon)

Deploy the machine and start enumerating.

Every game starts with an opening. Time to see what's on the board.

Tools: nmap, gobuster (or dirb/feroxbuster)

Hints:
- Run a standard nmap scan
- Try directory brute-forcing with a common wordlist
- Check robots.txt

| # | Question | Answer |
|---|----------|--------|
| 1 | How many open ports does the target have? | `2` |
| 2 | What is the name of the SQL file found in the exposed directory? | `db_backup.sql` |
| 3 | What directory returns a 403 status code? | `/admin/` |

---

## Task 2 - Middle game (web exploitation)

You found a backup file. What's in it? And once you're logged in, are you really stuck on just your own profile?

Hints:
- Look at the SQL dump for password hashes
- Use john or hashcat with rockyou.txt on the weak ones
- After logging in, pay attention to the URL parameters

| # | Question | Answer |
|---|----------|--------|
| 4 | What is Bobby's password? | `chess123` |
| 5 | What is Magnus's SSH password found through the IDOR vulnerability? | `Kn1ght_t0_e4!` |

---

## Task 3 - Into the endgame (initial foothold)

Use what you found to get a shell on the box.

Hints:
- People reuse passwords
- Once you're in, grab the user flag and start looking for privesc vectors
- Check: sudo -l, cron jobs, SUID binaries

| # | Question | Answer |
|---|----------|--------|
| 6 | What is the user flag? | `THM{p4wn_t0_e4}` |
| 7 | What Python script can magnus run as root with sudo? | `/opt/chessclub/backup.py` |

---

## Task 4 - Checkmate (privilege escalation)

There's a Python script you can run as root. How do you abuse it?

Hints:
- Read the script. What does it import?
- When Python imports a module, where does it look first?
- What if you could put something in that search path?

| # | Question | Answer |
|---|----------|--------|
| 8 | What standard Python module does backup.py import that you can hijack? | `zipfile` |
| 9 | What is the root flag? | `THM{ch3ckm4t3_k1ng_d0wn}` |

---

## Task 5 - Post-game analysis

What went wrong, and how would you fix it?

| # | Question | Answer |
|---|----------|--------|
| 10 | What type of vulnerability allowed you to view Magnus's private notes? | `IDOR` |
| 11 | What file should never have been stored under the web root? | `db_backup.sql` |
| 12 | How could the privilege escalation have been prevented? (one fix) | `Remove write permissions on /opt/chessclub/` |
