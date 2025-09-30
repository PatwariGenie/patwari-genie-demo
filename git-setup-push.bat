@echo off
echo === GitHub Setup & Push Script ===

:: Configure Git identity (only runs once, will be remembered)
git config --global user.name "PatwariGenie"
git config --global user.email "188211350+PatwariGenie@users.noreply.github.com"

echo.
echo ✅ Git identity configured:
git config --global --list
echo.

:: Move into project folder (the folder where this script is placed)
cd /d %~dp0

:: Stage all changes
git add .

:: Commit if there are changes
git diff --cached --quiet
if %errorlevel% equ 0 (
    echo ⚡ Nothing new to commit
) else (
    git commit -m "Update from batch script"
)

:: Ensure branch is main
git branch -M main

:: Push to GitHub
git push -u origin main

pause
