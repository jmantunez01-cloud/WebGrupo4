"""Comprueba por FTP que los archivos propios han llegado completos al hosting.

InfinityFree deja a veces archivos nuevos vacíos aunque la subida termine bien.
Compara el tamaño de cada archivo y vuelve a subir los que no coincidan.
"""
import ftplib
import os
import subprocess
import sys
import time

CARPETA = "/htdocs/"
PATRONES = ["*.php", "css/*.css", "js/*.js", ".htaccess", "includes/.htaccess"]
NO_PUBLICADOS = ("config.example.php", "herramientas/", "src/", "vendors/")
INTENTOS = 3


def conectar():
    ftp = ftplib.FTP(os.environ["FTP_SERVER"], timeout=60)
    ftp.login(os.environ["FTP_USERNAME"], os.environ["FTP_PASSWORD"])
    ftp.voidcmd("TYPE I")
    return ftp


def incompletos(archivos):
    ftp = conectar()
    malos = []
    for archivo in archivos:
        try:
            tamano = ftp.size(CARPETA + archivo)
        except ftplib.error_perm:
            tamano = None  # no existe en el servidor
        if tamano != os.path.getsize(archivo):
            print(f"{archivo}: {tamano} bytes en el servidor, {os.path.getsize(archivo)} en el repositorio")
            malos.append(archivo)
    ftp.quit()
    return malos


def subir(archivos):
    ftp = conectar()
    for archivo in archivos:
        with open(archivo, "rb") as contenido:
            ftp.storbinary("STOR " + CARPETA + archivo, contenido)
        print(f"{archivo}: subido de nuevo")
    ftp.quit()


salida = subprocess.run(["git", "ls-files", *PATRONES], capture_output=True, text=True, check=True).stdout
pendientes = [a for a in salida.splitlines() if not a.startswith(NO_PUBLICADOS)]
print(f"Comprobando {len(pendientes)} archivos")

for intento in range(INTENTOS):
    try:
        pendientes = incompletos(pendientes)
        if not pendientes:
            print("Todos los archivos han llegado completos")
            sys.exit(0)
        subir(pendientes)
    except (OSError, EOFError, ftplib.Error) as error:
        print(f"Intento {intento + 1}: {error}")
    time.sleep(5)

try:
    pendientes = incompletos(pendientes)
except (OSError, EOFError, ftplib.Error) as error:
    sys.exit(f"No se ha podido comprobar la subida: {error}")
if pendientes:
    sys.exit("Archivos incompletos en el servidor: " + ", ".join(pendientes))
print("Todos los archivos han llegado completos")
