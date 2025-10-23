# Sistema de Turnos para Peluquería - Minimalista Violáceo

Aplicación minimalista para gestionar turnos de peluquería con una interfaz de usuario en tonos violáceos.

## Características

- Registro de turnos con nombre de cliente, fecha, hora y servicio
- Visualización de turnos ordenados por fecha y hora
- Eliminación de turnos
- Interfaz minimalista con estética violácea

## Requisitos

- Python 3.6 o superior
- MySQL Server
- Bibliotecas Python:
  - tkinter (incluido en la mayoría de instalaciones de Python)
  - mysql-connector-python
  - tkcalendar

## Instalación

1. Instalar las dependencias necesarias:

```
pip install mysql-connector-python tkcalendar
```

2. Configurar la base de datos MySQL:

- Ejecutar el script SQL ubicado en `sql/turnos.sql`
- Alternativamente, ejecutar manualmente las siguientes consultas:

```sql
CREATE DATABASE Turnos;
USE Turnos;

CREATE TABLE turnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    servicio VARCHAR(100) NOT NULL
);
```

## Uso

Ejecutar el archivo Python:

```
python turnos_peluqueria_minimalista.py
```

## Crear archivo ejecutable (.exe)

Para crear un archivo ejecutable independiente:

1. Instalar PyInstaller:

```
pip install pyinstaller
```

2. Crear el ejecutable:

```
pyinstaller --onefile --windowed turnos_peluqueria_minimalista.py
```

El archivo .exe resultante se encontrará en la carpeta `dist`.

## Configuración de la conexión a la base de datos

Si necesita modificar los parámetros de conexión a la base de datos, edite las siguientes líneas en el archivo `turnos_peluqueria_minimalista.py`:

```python
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="Turnos"
)
```