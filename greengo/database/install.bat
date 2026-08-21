@echo off
C:\xampp\mysql\bin\mysql.exe -u root -e "DROP DATABASE IF EXISTS greenloop; CREATE DATABASE greenloop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if errorlevel 1 exit /b 1
C:\xampp\mysql\bin\mysql.exe -u root greenloop < c:\xampp\htdocs\greengo\database\schema.sql
if errorlevel 1 exit /b 1
C:\xampp\mysql\bin\mysql.exe -u root greenloop < c:\xampp\htdocs\greengo\database\seed.sql
if errorlevel 1 exit /b 1
C:\xampp\mysql\bin\mysql.exe -u root -e "USE greenloop; SELECT COUNT(*) AS users FROM users; SELECT COUNT(*) AS categories FROM waste_categories;"
echo DONE
