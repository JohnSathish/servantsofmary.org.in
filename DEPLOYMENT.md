# Deploying to Live – https://servantsofmary.org.in

## Pre-deployment checklist

### 1. Code changes

- **wp-config.php** includes live URL detection. When the site runs on `servantsofmary.org.in`, it uses `https://servantsofmary.org.in` and forces SSL admin.
- **Theme** uses `home_url()` and WordPress APIs for links, so URLs adapt to the environment.

### 2. Before moving to production

1. **Update wp-config.php on the live server**  
   - Set DB credentials for the production database:
     - `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST`
   - The production URL block (lines ~27–35) will only apply when the site is served from `servantsofmary.org.in`.

2. **Replace security keys**  
   - Generate new keys at: https://api.wordpress.org/secret-key/1.1/salt/  
   - Replace `AUTH_KEY`, `SECURE_AUTH_KEY`, etc. in `wp-config.php` on the live server.

3. **Database URL search-replace** (if moving from local/staging)  
   - If moving from `http://localhost/servantsofmary.org.in` or similar, run a search-replace on the database:
     - **From:** `http://localhost/servantsofmary.org.in` or `http://yourserver/servantsofmary.org.in`
     - **To:** `https://servantsofmary.org.in`
   - Tools: [Better Search Replace](https://wordpress.org/plugins/better-search-replace/) plugin, or WP-CLI:  
     `wp search-replace 'http://old-url' 'https://servantsofmary.org.in' --all-tables`

4. **SSL certificate**  
   - Ensure HTTPS is enabled on the hosting. The config handles `X-Forwarded-Proto` for load balancers/reverse proxies.

5. **File permissions**  
   - Folders: `755`  
   - Files: `644`  
   - `wp-config.php`: `600` or `640` (restricted)

6. **HTTPS redirect** (if site is in document root)  
   Add at the very top of `.htaccess`, before `# BEGIN WordPress`:
   ```apache
   <IfModule mod_rewrite.c>
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteCond %{HTTP_HOST} ^(www\.)?servantsofmary\.org\.in$ [NC]
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   </IfModule>
   ```
   After deploying, go to **Settings → Permalinks → Save** so WordPress rewrites are correct. If the site lives in a subfolder, adjust `RewriteBase` accordingly.

7. **Remove or disable debug**  
   - Keep `WP_DEBUG` set to `false` in production.

### 3. After deployment

1. **Login:** go to `https://servantsofmary.org.in/wp-admin/`
2. **Permalinks:** Settings → Permalinks → Save (to flush rewrite rules)
3. **Customizer:** verify site title, contact info, and front page settings
4. **Clear caches** if using caching or CDN
5. **Test forms** (contact, donate) and other core flows
