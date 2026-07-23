# Sync local backup folder to Google Drive (Drive for Desktop)
# 1) Install Google Drive for Desktop
# 2) Create a folder in your Drive named: POS_BACKUP
# 3) Edit $GDrivePath below to match your drive letter or path

$Source = "C:\POS_BACKUP"
$GDrivePath = "G:\My Drive\POS_BACKUP"   # <-- change if needed

if (!(Test-Path $Source)) { New-Item -ItemType Directory -Path $Source | Out-Null }
if (!(Test-Path $GDrivePath)) { Write-Host "Google Drive path not found: $GDrivePath"; exit 1 }

robocopy $Source $GDrivePath /MIR /R:2 /W:2
Write-Host "Sync complete."
