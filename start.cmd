@echo off
chcp 65001 >nul
setlocal
cd /d "%~dp0"

rem ============================================================
rem  CGA Myanmar - local development server
rem  Starts Laravel on http://127.0.0.1:8000 and opens the browser.
rem  Keep this window open while you use the site.
rem ============================================================

set "PHP_BIN=php"
php -v >nul 2>&1
if errorlevel 1 (
    if exist "%LOCALAPPDATA%\Programs\PHP\current\php.exe" (
        set "PHP_BIN=%LOCALAPPDATA%\Programs\PHP\current\php.exe"
    ) else (
        echo.
        echo [ERROR] PHP 8.4+ was not found.
        echo         Install PHP or add it to PATH, then run this file again.
        echo.
        pause
        exit /b 1
    )
)

rem --- Already running? Just open the browser. -----------------
netstat -ano | findstr /R /C:":8000 .*LISTENING" >nul 2>&1
if not errorlevel 1 (
    echo The server is already running at http://127.0.0.1:8000
    start "" http://127.0.0.1:8000
    timeout /t 3 >nul
    exit /b 0
)

rem --- MySQL check (XAMPP). -----------------------------------
netstat -ano | findstr /R /C:":3306 .*LISTENING" >nul 2>&1
if errorlevel 1 (
    echo.
    echo [WARNING] MySQL is not running on port 3306.
    echo           Start MySQL in the XAMPP Control Panel, or the site
    echo           will show a database error.
    echo.
)

echo.
echo  CGA Myanmar
echo  -----------
echo  Site  : http://127.0.0.1:8000
echo  Admin : http://127.0.0.1:8000/admin
echo.
echo  Keep this window open. Press Ctrl+C to stop the server.
echo.

rem --- Open the browser once the port is actually listening. ---
start "" /b powershell -NoProfile -WindowStyle Hidden -Command ^
 "$url='http://127.0.0.1:8000'; for($i=0;$i -lt 40;$i++){ try { $c=New-Object Net.Sockets.TcpClient('127.0.0.1',8000); $c.Close(); Start-Process $url; break } catch { Start-Sleep -Milliseconds 500 } }"

"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000

rem --- If the server exits unexpectedly, keep the error visible. ---
echo.
echo The server has stopped.
pause
