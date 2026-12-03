# Guía de Despliegue y Pruebas: Servidor VPN WireGuard (`wg-easy`) en VirtualBox

Esta guía resume el proceso completo para desplegar un servidor VPN WireGuard mediante Docker (`wg-easy`) en una máquina virtual Ubuntu, resolver los errores habituales de configuración y probar la conexión desde una segunda máquina virtual cliente dentro de la misma red local.

---

## Fase 1: Preparación del Servidor VPN (`wg-easy`)

### 1. Configuración de red en VirtualBox (Servidor Ubuntu)
1. Abre **Configuración > Red > Adaptador 1** en la máquina virtual del servidor.
2. Cambia el modo de conexión de `NAT` a **Adaptador puente (Bridged Adapter)** y selecciona tu tarjeta de red activa.
   - *Explicación:* Permite que la máquina virtual obtenga una dirección IP propia dentro de tu red local (por ejemplo, `192.168.1.X`) para comunicarse directamente con otros equipos sin bloqueos de NAT.
3. Consulta la IP local asignada al servidor ejecutando:
   ```bash
   hostname -I
   ```

### 2. Generación del hash bcrypt para la contraseña
Las versiones recientes de `wg-easy` (v14+) no admiten contraseñas en texto plano (`PASSWORD`) y exigen un hash cifrado (`PASSWORD_HASH`).

Ejecuta el siguiente comando para generar el hash oficial usando la herramienta interna `wgpw`:
```bash
sudo docker exec -it wg-easy wgpw 'TU_CONTRASEÑA'
```
*(La salida tendrá el formato `PASSWORD_HASH='$2a$12$...'`).*

### 3. Archivo `docker-compose.yaml` corregido
* **Puntos clave:**
  - Verifica que el nombre de la variable sea exactamente `WG_HOST`.
  - En Docker Compose, **duplica cada símbolo `$` (`$$`)** dentro del hash bcrypt para evitar que los interprete como variables de entorno vacías.

```yaml
services:
  wg-easy:
    image: ghcr.io/wg-easy/wg-easy:latest
    container_name: wg-easy
    environment:
      - WG_HOST=TU_IP_PUBLICA_O_DOMINIO
      - PASSWORD_HASH=$$2a$$12$$TU_HASH_BCRYPT_CON_DOBLE_DOLAR
      - WG_PORT=51820
      - PORT=51821
    volumes:
      - ./etc_wireguard:/etc/wireguard
      - /lib/modules:/lib/modules:ro
    ports:
      - "51820:51820/udp"
      - "51821:51821/tcp"
    cap_add:
      - NET_ADMIN
      - SYS_MODULE
    sysctls:
      - net.ipv4.ip_forward=1
      - net.ipv4.conf.all.src_valid_mark=1
    restart: unless-stopped
```

### 4. Despliegue y verificación del contenedor
Levanta el contenedor forzando la recreación para aplicar las variables, verifica que el hash se haya cargado completo y revisa los logs:
```bash
sudo docker compose up -d --force-recreate
sudo docker exec wg-easy printenv PASSWORD_HASH
sudo docker logs --tail 20 wg-easy
```

---

## Fase 2: Gestión en el Panel Web (`wg-easy`)

1. **Acceso al panel de administración:**
   Abre un navegador web y entra en `http://IP_LOCAL_SERVIDOR:51821`. Inicia sesión utilizando tu contraseña en texto plano.
2. **Creación del perfil de cliente:**
   Haz clic en **+ New**, asigna un nombre identificativo (por ejemplo, `Ubuntu_Cliente`) y descarga su archivo de configuración `.conf`.

---

## Fase 3: Configuración y Prueba desde el Cliente Ubuntu

### 1. Configuración de red en VirtualBox (Cliente Ubuntu)
Configura la segunda máquina virtual también en modo **Adaptador puente (Bridged Adapter)** para que pertenezca a la misma subred que el servidor.

### 2. Instalación de herramientas en el Cliente Ubuntu
Instala `wireguard` para gestionar el túnel y `resolvconf` para administrar automáticamente las configuraciones DNS incluidas en el archivo `.conf`:
```bash
sudo apt update && sudo apt install -y wireguard resolvconf
```

### 3. Configuración del túnel (`wg0.conf`)
Crea el archivo de interfaz en el cliente y pega el contenido del archivo `.conf` descargado anteriormente:
```bash
sudo nano /etc/wireguard/wg0.conf
```
* **Ajuste para pruebas en red local (sin abrir puertos en el router):**
  Sustituye la IP pública en la línea `Endpoint` por la **IP local del Servidor Ubuntu**:
  ```ini
  Endpoint = IP_LOCAL_DEL_SERVIDOR:51820
  ```

### 4. Activación y comprobación de la conexión VPN
* **Encender el túnel VPN:**
  ```bash
  sudo wg-quick up wg0
  ```
* **Verificar el intercambio de claves (*handshake*) y transferencia de datos (`rx` / `tx`):**
  ```bash
  sudo wg show
  ```
* **Comprobar conectividad directa hacia la IP interna del servidor VPN:**
  ```bash
  ping -c 4 10.8.0.1
  ```
* **Apagar el túnel al finalizar las pruebas:**
  ```bash
  sudo wg-quick down wg0
  ```

---

## Comandos Útiles Adicionales
* **Conectar el túnel automáticamente al arrancar el Cliente Ubuntu:**
  ```bash
  sudo systemctl enable wg-quick@wg0
  ```
* **Desactivar el arranque automático:**
  ```bash
  sudo systemctl disable wg-quick@wg0
  ```
