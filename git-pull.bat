@echo off
echo === GitHub Pull Latest Changes Script ===

:: Move into project folder (where script is placed)
cd /d %~dp0

:: Fetch and pull latest changes
git pull origin main

pause
