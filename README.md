# Curso de Desarrollo Web

Mi ruta de aprendizaje en desarrollo web, desde cero hasta full stack: **PHP, SQL Server, JavaScript, jQuery y Node.js**.

En este repositorio guardo los ejercicios y prácticas de cada lección. Cada commit es un paso de mi avance.

## Tecnologías

| Área | Tecnologías |
|---|---|
| Frontend | HTML, CSS, Bootstrap, JavaScript, jQuery, AJAX |
| Backend | PHP, Node.js, Express |
| Base de datos | SQL Server |
| Herramientas | VS Code, XAMPP, Git, GitHub |

## Progreso

- [x] **Etapa 0:** Cómo funciona la web (cliente, servidor, HTTP, GET y POST)
- [x] **Etapa 1:** HTML básico y formularios
- [x] **Etapa 2:** Fundamentos de programación con PHP
  - [x] Variables, tipos de datos y concatenación
  - [x] Condiciones (`if`, `else`, `elseif`) y validación de formularios
  - [x] Arreglos y ciclos (`foreach`, `while`)
  - [x] Funciones
- [x] **Etapa 3:** SQL Server (`CREATE`, `INSERT`, `SELECT`, `UPDATE`, `DELETE`, `FOREIGN KEY`, `JOIN`)
- [ ] **Etapa 4:** PHP + SQL Server con PDO (consultas preparadas)
  - [x] Conexión con `pdo_sqlsrv` y `conectar.php`
  - [x] Consulta con `JOIN` y filtro por POST (`bindParam`)
  - [ ] Segundo filtro (`id_empresa`) e `INSERT` con PDO
- [ ] **Etapa 5:** JavaScript
- [ ] **Etapa 6:** jQuery, AJAX y Bootstrap
- [ ] **Etapa 7:** Node.js + Express
- [ ] **Proyecto final:** Gestor de proyectos (CRUD completo)

## Archivos

| Archivo | Qué hace |
|---|---|
| `hola.php` | Primer programa en PHP: comprueba que el servidor funciona |
| `formulario.html` | Formulario HTML que envía datos por POST |
| `saludo.php` | Recibe los datos del formulario, los valida y muestra un saludo |
| `variables.php` | Variables, tipos de datos, operaciones y concatenación |
| `condiciones.php` | Condiciones `if` / `elseif` / `else` con operadores lógicos |
| `arreglos.php` | Arreglos asociativos, `foreach`, filtro con contador y salida en JSON |
| `ciclos.php` | Ciclo `while`, simulación de `fetch()` con `array_shift` e inicialización del arreglo de respuesta |
| `sql/curso_web.sql` | Script de la base de datos `curso_web` (tablas, datos de ejemplo) |
| `conectar.php` | Conexión PDO a SQL Server (solo conecta, no imprime nada) |
| `filtro.html` | Formulario que envía la prioridad por POST |
| `proyecto.php` | Consulta con `JOIN` y filtro con `bindParam`; responde en JSON |
| `funciones.php` | Funciones propias con parámetros tipados y `return` (`calcularTotal`, `evaluarNota`) |

## Cómo ejecutarlo

1. Instalar [XAMPP](https://www.apachefriends.org/) e iniciar **Apache** desde el panel de control.
2. Clonar este repositorio dentro de la carpeta `htdocs`:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/killernauterops37/curso-desarrollo-web.git curso
   ```
3. Abrir en el navegador: `http://localhost/curso/formulario.html`

## Lo que voy aprendiendo

- Leer los mensajes de error: dicen **qué** falló y **en qué línea**.
- Usar `var_dump()` para ver los datos reales en vez de adivinar.
- Los nombres deben coincidir letra por letra: el `name` del HTML con `$_POST['...']`, y las variables con su declaración.
- `=` guarda un valor, `==` y `===` comparan.
- Validar los datos **antes** de usarlos.
- Inicializar los arreglos antes de un ciclo: si no hay datos, la respuesta sigue siendo JSON válido (`{"data": []}`).
- Listas en plural (`$proyectos`), elementos en singular (`$proyecto`).
- `return` entrega un valor; `echo` solo lo muestra. Una función no ve las variables de afuera: se le pasan como parámetros.

- Para que PHP hable con SQL Server hace falta la extensión `pdo_sqlsrv` con el nombre exacto: versión de PHP, `ts`/`nts` y `x64`/`x86` deben coincidir con `phpinfo()`.
- Los marcadores (`:prioridad`) con `bindParam` evitan la inyección SQL.
- El archivo de conexión solo conecta: cualquier texto impreso rompe el JSON.

## Autor

**Samuel**: [@killernauterops37](https://github.com/killernauterops37)
