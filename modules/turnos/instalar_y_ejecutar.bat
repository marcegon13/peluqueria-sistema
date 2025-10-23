@echo off
echo Instalando dependencias para Sistema de Turnos Peluqueria...
pip install -r requirements.txt

echo.
echo Dependencias instaladas correctamente.
echo.
echo Ejecutando aplicacion de Turnos...
python turnos_peluqueria_minimalista.py