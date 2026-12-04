# PHP Basics
Данный каталог создан для сервиса C:\Apache24 как расположение тестовых страниц для изучения основ PHP 8.5


### Настройки, сделанные в C:\Apache24\conf\httpd.conf :
```
LoadModule php_module "D:/PHP/php8apache2_4.dll"
PHPIniDir "D:/PHP"
```
```
ServerName localhost
```
```
DocumentRoot "D:/GIT/PHP_Basics/www"
<Directory "D:/GIT/PHP_Basics/www">
```
```
<IfModule dir_module>
    DirectoryIndex index.html index.php
</IfModule>
```
```
ErrorLog "D:/GIT/PHP_Basics/logs/error.log"
```
```
 CustomLog "D:/GIT/PHP_Basics/logs/access.log" common
```
```
<IfModule mime_module>
    AddType application/x-httpd-php .php
    AddType application/x-httpd-php-source .phps
```
### Настройки, сделанные в php.ini :
```
extension=mbstring
```
```
extension_dir = "D:\PHP\ext"
```