1. Set up file permissions
    - sudo chown -R $USER:www-data .
    - sudo find . -type f -exec chmod 664 {} \;
    - sudo find . -type d -exec chmod 775 {} \;
    - sudo chgrp -R www-data storage bootstrap/cache
    - sudo chmod -R ug+rwx storage bootstrap/cache
2. Create database
3. Create .env file, fill in the variables
    - cp .env.example .env
4. Install composer dependencies
    - composer install
5. Run migrations
    - php artisan migrate
6. Add nginx virtual host
    - cp nginx.conf.example /etc/nginx/sites-available/forms-api.loc.conf
    - ln -s /etc/nginx/sites-available/vector-crm /etc/nginx/sites-enabled/
    - systemctl restart nginx
7. Add user
    - php artisan make:filament-user