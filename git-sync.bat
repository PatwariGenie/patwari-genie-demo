@echo off
echo === GitHub Daily Sync Script ===

:: Move into project folder (where script is placed)
cd /d %~dp0

:: Stage all changes
git add .

:: Commit if there are changes
git diff --cached --quiet
if %errorlevel% equ 0 (
    echo ⚡ Nothing new to commit
) else (
    git commit -m "Update from git-sync script"
)

:: Push to GitHub
git push

pause
