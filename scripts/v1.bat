@echo off
set BASE=http://localhost:8000/api/v1

curl.exe -s %BASE%/contrats > %TEMP%\v1_liste.json
curl.exe -s %BASE%/contrats/1 > %TEMP%\v1_une.json
