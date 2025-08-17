# Script para limpiar carpeta XAMPP existente y permitir instalación
Write-Host "=== LIMPIEZA PARA INSTALACIÓN DE XAMPP ===" -ForegroundColor Green

# Verificar si existe la carpeta C:\xampp
if (Test-Path "C:\xampp") {
    Write-Host "📁 Carpeta C:\xampp encontrada" -ForegroundColor Yellow
    
    # Crear carpeta de respaldo con timestamp
    $timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
    $backupPath = "C:\xampp_old_$timestamp"
    
    Write-Host "📦 Moviendo carpeta existente a: $backupPath" -ForegroundColor Blue
    
    try {
        # Mover la carpeta existente
        Move-Item "C:\xampp" $backupPath -Force
        Write-Host "✅ Carpeta movida exitosamente" -ForegroundColor Green
        Write-Host "📍 Backup guardado en: $backupPath" -ForegroundColor Cyan
        
        # Verificar que se movió correctamente
        if (!(Test-Path "C:\xampp")) {
            Write-Host "✅ C:\xampp está ahora vacío y listo para instalación" -ForegroundColor Green
            Write-Host ""
            Write-Host "🎯 AHORA PUEDES:" -ForegroundColor Yellow
            Write-Host "1. Hacer clic en 'Aceptar' en el instalador" -ForegroundColor White
            Write-Host "2. Continuar con la instalación en C:\xampp" -ForegroundColor White
        } else {
            Write-Host "❌ Error: La carpeta aún existe" -ForegroundColor Red
        }
        
    } catch {
        Write-Host "❌ Error al mover la carpeta: $($_.Exception.Message)" -ForegroundColor Red
        Write-Host ""
        Write-Host "💡 SOLUCIÓN ALTERNATIVA:" -ForegroundColor Yellow
        Write-Host "1. Cancela el instalador" -ForegroundColor White
        Write-Host "2. Elimina manualmente C:\xampp desde el Explorador de archivos" -ForegroundColor White
        Write-Host "3. Ejecuta el instalador nuevamente" -ForegroundColor White
    }
    
} else {
    Write-Host "✅ C:\xampp no existe - listo para instalación" -ForegroundColor Green
}

Write-Host ""
Write-Host "=== PROCESO COMPLETADO ===" -ForegroundColor Green
