# Script PowerShell pour configurer le Port Forwarding WSL → Windows
# À exécuter en tant qu'Administrateur dans PowerShell Windows

Write-Host "=== Configuration Port Forwarding pour Medical Mobile App ===" -ForegroundColor Cyan
Write-Host ""

# IP WSL
$wslIP = "172.24.56.219"

# Supprimer les forwards existants (si ils existent)
Write-Host "Nettoyage des forwards existants..." -ForegroundColor Yellow
netsh interface portproxy delete v4tov4 listenport=8000 listenaddress=0.0.0.0 2>$null
netsh interface portproxy delete v4tov4 listenport=8081 listenaddress=0.0.0.0 2>$null

# Ajouter les nouveaux forwards
Write-Host "Configuration du forward Laravel (port 8000)..." -ForegroundColor Green
netsh interface portproxy add v4tov4 listenport=8000 listenaddress=0.0.0.0 connectport=8000 connectaddress=$wslIP

Write-Host "Configuration du forward Expo (port 8081)..." -ForegroundColor Green
netsh interface portproxy add v4tov4 listenport=8081 listenaddress=0.0.0.0 connectport=8081 connectaddress=$wslIP

Write-Host ""
Write-Host "=== Forwards actifs ===" -ForegroundColor Cyan
netsh interface portproxy show all

Write-Host ""
Write-Host "=== Votre IP Windows ===" -ForegroundColor Cyan
$windowsIP = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object {$_.InterfaceAlias -like "*Wi-Fi*" -or $_.InterfaceAlias -like "*Ethernet*"} | Where-Object {$_.IPAddress -notlike "169.*"} | Select-Object -First 1).IPAddress

if ($windowsIP) {
    Write-Host "Votre IP Windows: $windowsIP" -ForegroundColor Green
    Write-Host ""
    Write-Host "=== Configuration à utiliser ===" -ForegroundColor Yellow
    Write-Host "Dans src/constants/config.ts, utilisez:" -ForegroundColor White
    Write-Host "  http://${windowsIP}:8000/api/mobile" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Pour tester depuis votre téléphone:" -ForegroundColor White
    Write-Host "  http://${windowsIP}:8000" -ForegroundColor Cyan
} else {
    Write-Host "Impossible de trouver l'IP Windows automatiquement." -ForegroundColor Red
    Write-Host "Utilisez la commande 'ipconfig' pour la trouver manuellement." -ForegroundColor Yellow
}

Write-Host ""
Write-Host "=== Règles Pare-feu ===" -ForegroundColor Cyan
Write-Host "Configuration des règles pare-feu pour autoriser les connexions..." -ForegroundColor Yellow

# Règle pare-feu pour Laravel
New-NetFirewallRule -DisplayName "Laravel Dev Server (WSL)" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow -ErrorAction SilentlyContinue

# Règle pare-feu pour Expo
New-NetFirewallRule -DisplayName "Expo Metro (WSL)" -Direction Inbound -LocalPort 8081 -Protocol TCP -Action Allow -ErrorAction SilentlyContinue

Write-Host "Règles pare-feu configurées!" -ForegroundColor Green
Write-Host ""
Write-Host "=== Terminé! ===" -ForegroundColor Green
Write-Host "Vous pouvez maintenant tester depuis votre téléphone." -ForegroundColor White
Write-Host ""
Write-Host "Pour supprimer les forwards plus tard:" -ForegroundColor Gray
Write-Host "  netsh interface portproxy delete v4tov4 listenport=8000 listenaddress=0.0.0.0" -ForegroundColor DarkGray
Write-Host "  netsh interface portproxy delete v4tov4 listenport=8081 listenaddress=0.0.0.0" -ForegroundColor DarkGray
