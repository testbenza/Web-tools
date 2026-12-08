# Railway deployment
1. Upload all files (including dotfiles) into a private GitHub repository; do not commit real credentials.
2. Add MySQL in Railway project tool-hub. Create a web service from the repository, using Dockerfile.
3. Set MYSQLHOST, MYSQLPORT, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD as references to the MySQL service variables. Set SETUP_KEY to a long random secret in Railway, and optionally LINE_TOKEN. Never put these in GitHub.
4. Attach a persistent volume to the web service at /var/www/html/storage. Generate a public domain targeting port 8080. The startup script initializes tables if absent.
5. Use HTTPS, create first admin with SETUP_KEY, test login, requests, direct borrowing, returns, photos and scanner. Test cron.php separately using a scheduled service with the same DB variables. Keep student data out until security and backup checks are complete.
