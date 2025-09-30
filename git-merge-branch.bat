@echo off
echo === GitHub Merge Branch into Main Script ===

:: Move into project folder (where script is placed)
cd /d %~dp0

:: Ask for branch name to merge
set /p branchName="Enter branch name to merge into main: "

:: Switch to main branch
git checkout main

:: Pull latest main from GitHub
git pull origin main

:: Merge the branch into main
git merge %branchName%

:: Push updated main to GitHub
git push origin main

echo ✅ Branch '%branchName%' merged into 'main' and pushed to GitHub.
pause
