# Evaluación Práctica #2 – ITCA

Proyecto en PHP para la evaluación de "Aplicación de metodologías ágiles y control de calidad de software". Incluye un login básico, cálculo de áreas/volúmenes y clasificación de triángulos. Preparado para trabajar con Git/GitHub y etiquetado final.

## Contenido
- **`index.php`**: Página de inicio con enlaces a los ejercicios.
- **`login.php`**: Formulario de acceso (usuario/contraseña predefinidos).
- **`panel.php`**: Panel protegido tras login con enlaces a ejercicios.
- **`logout.php`**: Cierre de sesión.
- **`figuras.php`**: Cálculo de área y perímetro (rectángulo) y área/volumen (cilindro).
- **`triangulos.php`**: Clasificación de triángulos (equilátero, isósceles, escaleno) con validaciones.
- **`estilos.css`**: Opcional (si se desea personalizar estilos).

## Requisitos
- PHP 7.4+ (recomendado PHP 8+)
- Servidor local (XAMPP, WAMP o similar)
- Git instalado
- Navegador web moderno

## Ejecución local
1. Copiar el proyecto a el directorio del servidor, por ejemplo: `c:/xampp/htdocs/evalp2-062424/`.
2. Iniciar Apache (XAMPP) y abrir en el navegador:
   - `http://localhost/evalp2-062424/` (inicio)
   - `http://localhost/evalp2-062424/login.php` (login)

## Credenciales de prueba
- Usuario: `admin`
- Contraseña: `1234`

## Ejercicio 1 – Login
- Autenticación simple con variables predefinidas.
- Uso de `$_SESSION` y `header()` para redirección.
- Página protegida: `panel.php` (requiere sesión activa).

## Ejercicio 2 – Figuras
- Rectángulo: área = `base * altura`, perímetro = `2 * (base + altura)`.
- Cilindro: área = `2 * π * r * (h + r)`, volumen = `π * r^2 * h`.
- Presentación con Bootstrap y validaciones mínimas de formulario.

## Ejercicio 3 – Triángulos
- Validación de lados positivos y desigualdades del triángulo.
- Clasificación: equilátero, isósceles, escaleno.
- Mensajes de error para casos inválidos.

## Flujo de trabajo con Git (sugerido)
1. Inicializar repositorio y rama principal:
   ```bash
   git init
   git branch -M main
   git remote add origin https://github.com/TU-USUARIO/eval2-062424.git
   ```
2. Crear ramas por ejercicio para evidenciar trabajo:
   ```bash
   git checkout -b feat/login
   # commits del ejercicio 1
   git checkout -b feat/figuras
   # commits del ejercicio 2
   git checkout -b feat/triangulos
   # commits del ejercicio 3
   ```
3. Hacer commits descriptivos (mínimo 2 por ejercicio):
   ```bash
   git add .
   git commit -m "feat(login): agrega formulario y validación básica"
   git commit -m "fix(login): maneja mensaje de error de credenciales"
   ```
4. Fusionar ramas a `main` mediante merge o pull request (si aplica):
   ```bash
   git checkout main
   git merge feat/login
   git merge feat/figuras
   git merge feat/triangulos
   ```

## Publicación y tag final
Cuando todo funcione correctamente:
```bash
git add .
git commit -m "Versión final del examen completado"
git tag -a v1.0.0 -m "Versión final del examen práctico"
git push origin main --tags
```

## Evidencia sugerida (para la rúbrica)
- Capturas de:
  - Commits y ramas en Git (historial y merges).
  - Funcionamiento del login, panel, y cierre de sesión.
  - Cálculos correctos en `figuras.php`.
  - Clasificación y validaciones en `triangulos.php`.
  - Tag `v1.0.0` en GitHub (Releases o lista de tags).

## Autor
- Nombre: [Tu Nombre]
- Carrera/Grupo: [Tu Grupo]
- Fecha: 24/06/2024 (o la correspondiente)

