@echo off
setlocal

set MYSQLBIN=C:\xampp\mysql\bin
set BACKUPDIR=C:\POS_BACKUP
set DB=pos_pharmacy_grocery

for /f "tokens=2 delims==" %%I in ('wmic os get localdatetime /value') do set dt=%%I
set DATESTAMP=%dt:~0,4%-%dt:~4,2%-%dt:~6,2%
set TIMESTAMP=%dt:~8,2%%dt:~10,2%%dt:~12,2%

if not exist "%BACKUPDIR%" mkdir "%BACKUPDIR%"

"%MYSQLBIN%\mysqldump.exe" -u root %DB% > "%BACKUPDIR%\%DB%_%DATESTAMP%_%TIMESTAMP%.sql"

echo Backup saved to %BACKUPDIR%
endlocal
