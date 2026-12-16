# Desplegar JKVAM en AWS

Adaptación de la práctica *Despliegue de una Aplicación Web Segura* a esta aplicación. La
infraestructura es la misma; cambian la base de datos y los archivos PHP.

```
Internet ──80──> Internet Gateway ──> EC2 (Apache + PHP)  ──3306──> RDS MySQL
                                      Public-Subnet-Web             Private-Subnet-DB1 / DB2
                                      10.0.1.0/24 · SG-Web          10.0.2.0/24, 10.0.3.0/24 · SG-RDS
```

Sustituye siempre lo que está en MAYÚSCULAS: `IP_EC2`, `ENDPOINT_RDS`, `CLAVE_MAESTRA`, `CLAVE_APP`.

## 0. Antes de clase

- [ ] **Exportar la base de datos**: phpMyAdmin de InfinityFree → base de datos → Exportar → Rápido → SQL.
      Guárdala como `jkvam.sql`. Contiene datos de clientes: no la subas a GitHub.
- [ ] **Llevar también `jkvam_v2.sql`** como alternativa, por si la exportación diera problemas.
- [ ] Tener el PDF de la práctica.

En AWS Academy: *Start Lab*, esperar al punto verde y abrir la consola. La clave SSH se descarga
en *AWS Details* → *Download PEM* (`labsuser.pem`); en EC2 se llama `vockey`.

## 1. Red (apartado 2 de la práctica)

| Recurso | Nombre | Valores |
|---|---|---|
| VPC | `VPC-ASIR-Web` | `10.0.0.0/16` |
| Subred pública | `Public-Subnet-Web` | `10.0.1.0/24`, con *Auto-assign public IPv4* |
| Subred privada 1 | `Private-Subnet-DB1` | `10.0.2.0/24`, zona us-east-1a |
| Subred privada 2 | `Private-Subnet-DB2` | `10.0.3.0/24`, zona us-east-1b |
| Internet Gateway | `IGW-ASIR` | Asociado a la VPC |
| Tabla de rutas pública | a elegir | `0.0.0.0/0` → `IGW-ASIR`, asociada **solo** a la subred pública |

## 2. Security Groups (apartado 3)

Los dos en `VPC-ASIR-Web`:

| Grupo | Entrada |
|---|---|
| `SG-Web` | HTTP 80 desde `0.0.0.0/0` · SSH 22 desde *My IP* |
| `SG-RDS` | MySQL 3306 con origen **`SG-Web`** (el grupo, no una IP) |

## 3. Base de datos RDS (apartado 4)

Créala antes que la EC2, porque tarda varios minutos.

1. RDS → *Subnet groups* → crear uno en `VPC-ASIR-Web` con las **dos subredes privadas**.
2. *Create database* → Standard → **MySQL**, plantilla Free tier (o la más pequeña disponible).
3. Identificador `asir-db`, usuario `asiruser` y una contraseña propia (`CLAVE_MAESTRA`).
4. VPC `VPC-ASIR-Web`, el grupo de subredes anterior, **Public access: No**, grupo `SG-RDS`
   (quitar `default`).
5. Cuando esté *Available*, copiar el **endpoint**.

**Versión:** MySQL 8.0 está en soporte extendido en RDS, que se cobra aparte. Mejor 8.4, salvo que el
profesor indique otra.

## 4. Servidor EC2 (apartado 5)

Amazon Linux 2023, `t2.micro`, clave `vockey`, `VPC-ASIR-Web`, `Public-Subnet-Web`, IP pública
activada y grupo `SG-Web`.

Desde PowerShell en el portátil, en la carpeta donde estén `labsuser.pem` y `jkvam.sql`:

```powershell
icacls labsuser.pem /inheritance:r /grant:r "${env:USERNAME}:R"
scp -i labsuser.pem jkvam.sql ec2-user@IP_EC2:
ssh -i labsuser.pem ec2-user@IP_EC2
```

Ya dentro de la EC2. Respecto a la práctica se añaden `php-mbstring`, que usa la aplicación, y `git`:

```bash
sudo dnf update -y
sudo dnf install -y httpd php php-mysqlnd php-mbstring mariadb105 git
sudo systemctl enable --now httpd php-fpm
php -m | grep -E 'mysqli|mbstring'
```

Deben aparecer las dos extensiones.

## 5. Crear e importar la base de datos (apartado 6.1)

```bash
mysql -h ENDPOINT_RDS -u asiruser -p
```

> `-p` va solo y la contraseña se escribe después. Con `-p asirpassword`, separado, MySQL
> entiende que `asirpassword` es el nombre de una base de datos.

```sql
CREATE DATABASE jkvam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'jkvam_app'@'10.0.1.%' IDENTIFIED BY 'CLAVE_APP';
GRANT SELECT, INSERT, UPDATE, DELETE ON jkvam.* TO 'jkvam_app'@'10.0.1.%';
EXIT;
```

La web no usa `asiruser`, que es el administrador. `jkvam_app` solo puede trabajar con los datos de
`jkvam` y solo desde la subred pública: es el principio de mínimo privilegio aplicado a la base de datos.

```bash
mysql -h ENDPOINT_RDS -u asiruser -p --default-character-set=utf8mb4 jkvam < jkvam.sql
mysql -h ENDPOINT_RDS -u asiruser -p jkvam -e "SHOW TABLES"
rm jkvam.sql
```

Deben salir **9 tablas**.

## 6. Instalar la aplicación (apartado 6.2)

```bash
sudo chown ec2-user:apache /var/www/html
git clone https://github.com/jmantunez01-cloud/WebGrupo4.git /var/www/html
cd /var/www/html
sudo cp herramientas/apache-aws.conf /etc/httpd/conf.d/jkvam.conf
cp config.example.php config.php
chmod 640 config.php
sudo chgrp apache config.php
nano config.php
```

```php
    'servidor'  => 'ENDPOINT_RDS',
    'usuario'   => 'jkvam_app',
    'password'  => 'CLAVE_APP',
    'basedatos' => 'jkvam',
    'puerto'    => 3306,
```

En nano: `Ctrl+O`, `Intro` y `Ctrl+X`. Después:

```bash
sudo apachectl configtest
sudo systemctl restart httpd php-fpm
```

Abre `http://IP_EC2` (con **http**, no https) y entra con tu usuario de siempre.

Si importaste `jkvam_v2.sql`, ningún técnico tiene contraseña todavía. Créala con:

```bash
php herramientas/poner_contrasena.php
```

## 7. Comprobaciones (apartado 7)

- [ ] La web funciona desde el navegador, también desde el móvil con datos.
- [ ] Se puede entrar, crear un ticket y ver una factura.
- [ ] RDS muestra *Publicly accessible: No*.
- [ ] El puerto 3306 no responde desde fuera. En el portátil, debe dar `TcpTestSucceeded : False`:

```powershell
Test-NetConnection ENDPOINT_RDS -Port 3306
```

- [ ] Los archivos internos están bloqueados. En la EC2, todos deben dar 403 o 404:

```bash
for r in config.php .git/config includes/sesion.php herramientas/apache-aws.conf; do
  curl -s -o /dev/null -w "%{http_code} $r\n" http://localhost/$r
done
```

## 8. Mejoras opcionales

**Cifrar la conexión con RDS.** Descarga el certificado y descomenta `ssl_ca` en `config.php`:

```bash
sudo mkdir -p /etc/pki/rds
sudo curl -o /etc/pki/rds/global-bundle.pem https://truststore.pki.rds.amazonaws.com/global/global-bundle.pem
```

**HTTPS.** Por HTTP las contraseñas viajan sin cifrar. Sin dominio se puede usar un certificado
autofirmado (el navegador mostrará un aviso). Requiere abrir el 443 en `SG-Web`, que no está en la
práctica: consúltalo con el profesor.

```bash
sudo dnf install -y mod_ssl
sudo sed -i 's/^SetEnvIf/# SetEnvIf/' /etc/httpd/conf.d/jkvam.conf
sudo systemctl restart httpd
```

## Si algo falla

| Síntoma | Causa probable |
|---|---|
| El navegador se queda cargando | Falta el 80 en `SG-Web`, la ruta al Internet Gateway, o entraste con `https://` |
| SSH no conecta | Ha cambiado tu IP (actualiza la regla 22) o la red del aula bloquea el puerto. Alternativa: *EC2 Instance Connect*, que necesita permitir el 22 desde el rango de AWS |
| `UNPROTECTED PRIVATE KEY FILE` | Repite el comando `icacls` |
| `mysql` se queda esperando | `SG-RDS` no tiene como origen `SG-Web`, o la RDS está en otra VPC |
| `Access denied` | Usuario o contraseña. `jkvam_app` solo entra desde `10.0.1.x` |
| `insecure transport` | La RDS exige cifrado: activa `ssl_ca` (apartado 8) |
| "El servicio no está disponible" | Falta `config.php` o sus datos están mal |
| `Unknown collation` al importar | Usa `jkvam_v2.sql` |
| Página en blanco o error 500 | Mira los registros de abajo |

```bash
sudo tail -20 /var/log/php-fpm/www-error.log /var/log/httpd/error_log
```

## Al terminar

- Al acabar el laboratorio la EC2 se para y **su IP pública puede cambiar**. La web seguirá
  funcionando con la IP nueva: no está escrita en ningún archivo.
- La RDS consume crédito mientras esté encendida: párala si no la vas a usar.
- Para actualizar la web: `cd /var/www/html && git pull`.
- Un `push` a `main` publica también en InfinityFree.
