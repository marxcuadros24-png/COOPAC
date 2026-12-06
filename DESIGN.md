# DESIGN.md — Cooperativa de Ahorro y Crédito Ancascocha (COOPANCAS)

## 1. Contexto y Benchmark de Dominio (Fase 0)
- **Dominio / Tipo de sistema:** Landing page institucional y de captación de socios para **Cooperativa de Ahorro y Crédito Ancascocha (COOPANCAS)** — COOPAC Nivel Operativo 2A, regulada bajo Ley N.° 30822, Registro SBS N.° 000150-2019-REG.COOPAC-SBS, RUC 20602061672, sede principal en **Jr. Comercio 512, Coracora**, provincia de Parinacochas, departamento de Ayacucho, Perú.
- **Identidad real (Escudo oficial COOPANCAS):** Logotipo circular oficial (`assets/images/logo-coopancas.jpg`) con dos pinos cooperativos verde bosque (`#1F6B3A`), colina cultivada (`#1D6D38`), sol naciente dorado (`#F9EC48`), cielo turquesa-salvia andino (`#8CC0B4`), silueta familiar y banda crema con la marca **COOPANCAS** en carbón profundo (`#1C1A0E`).
- **Plataforma objetivo:** Web estática responsiva (HTML5 + CSS3 + JavaScript puro sin build obligatorio, lista para hosting tradicional o estático, optimizada para conexiones móviles en Coracora y el sur de Ayacucho).
- **Usuario y contexto de uso:** Emprendedores locales, comerciantes de alimentos de primera necesidad, familias y estudiantes de Coracora y zonas aledañas que consultan productos, simulan ahorros o cuotas desde su celular y solicitan asesoría de un analista.
- **Referentes analizados:**
  1. **Cooperativa Santa María Magdalena (Ayacucho — `coopsantamaria.com.pe`):** Referente regional directo; acceso inmediato a simuladores de ahorro y crédito, líneas para emprendedores/estudios y claridad en la condición de socio mediante aportes.
  2. **Cooperativa Pacífico (`cp.com.pe`):** Referente nacional COOPAC; jerarquía editorial sobria, barra superior de contacto, CTA destacado "Hazte Socio" y pie institucional transparente (SBS, operación exclusiva con socios).
  3. **Cooperativa Ábaco (`abaco.com.pe`):** Referente digital; simuladores interactivos en vivo con sliders táctiles, cifras tabulares y formulario corto pre-vinculado al producto simulado.
- **Antipatrones del nicho a evitar:**
  - Carruseles lentos que ocultan la propuesta de valor y penalizan el LCP.
  - Contadores estáticos en `+ 0` o testimonios sin formato editorial.
  - Menús duplicados (desktop + lista repetida) y dropdowns inaccesibles en móvil.
  - Colores ajenos al escudo oficial (como gradientes morados/neón de plantilla SaaS) o sombras pesadas en tarjetas anidadas.

## 2. Dirección Visual y Densidad
- **Personalidad:** Solidez financiera cooperativa con calidez familiar y raíz andina — fiel al escudo **COOPANCAS** (dos pinos, sol naciente, cielo altoandino y familia).
- **Modo de color:** Light por defecto (alta legibilidad a plena luz del día en pantallas móviles y confianza institucional), con banda oscura verde-carbón en secciones estratégicas de contraste (Identidad Cooperativa y Footer).
- **Densidad:** Amplia y respirable en secciones narrativas (Hero, Productos, Testimonios, Cooperativa) y ordenada/funcional en Simuladores y Formulario de Analista.
- **Superficies:** Papel mineral cálido (`#F7F8F4`) con tarjetas blancas puras (`#FFFFFF`) delimitadas por bordes `1px` limpios (`#D6E0DA`), y acentos turquesa-salvia (`#E5F1EE`) y crema solar (`#FDFBE6`) tomados directamente del escudo.

## 3. Tokens de Color (Semánticos — Extraídos del Logo COOPANCAS)
Todos los pares texto/fondo verificados para cumplir WCAG AA / AAA:

| Token | Valor (Light) | Valor (Dark / Bandas oscuras) | Uso |
| :--- | :--- | :--- | :--- |
| `--bg-canvas` | `#F7F8F4` | `#0F1B14` | Fondo principal (blanco mineral cálido) |
| `--bg-surface` | `#FFFFFF` | `#16261D` | Tarjetas, simuladores, paneles de producto |
| `--bg-elevated` | `#E7F1EE` | `#1E3328` | Superficies secundarias (tinte del cielo `#8CC0B4` del escudo) |
| `--bg-sun-tint` | `#FCF9DE` | `#2B2814` | Badges suaves y notas informativas (tinte de la banda crema/sol del logo) |
| `--border-subtle` | `#D4DFD9` | `#2A4134` | Divisores y contornos `1px` |
| `--text-primary` | `#162119` | `#F4F7F4` | Títulos y contenido principal (carbón pino, contraste > 14:1) |
| `--text-secondary` | `#46594E` | `#B2C5BA` | Subtítulos, etiquetas y metadatos (contraste > 6.5:1) |
| `--accent-primary` | `#1F6B3A` | `#39A861` | Verde Pino COOPANCAS — CTA principal y foco activo (contraste 6.5:1 con `#FFFFFF`) |
| `--accent-primary-hover` | `#16522C` | `#4EC478` | Estado hover/active de CTA principal |
| `--accent-sky` | `#296B61` | `#8CC0B4` | Turquesa Andino accesible — acentos de ahorro, enlaces secundarios e íconos |
| `--accent-sun` | `#8A6500` | `#F9EC48` | Sol Andino — dorado vibrante sobre fondos oscuros (`#F9EC48`), ocre accesible (`#8A6500`) en texto claro |
| `--status-success` | `#1D6D38` | `#4EC478` | Confirmaciones y rendimiento positivo |
| `--status-warning` | `#92600A` | `#F9EC48` | Avisos de tasas referenciales |
| `--status-danger` | `#B91C1C` | `#F87171` | Errores de validación por campo |

## 4. Tipografía
Máximo 2 familias ligeras con `font-display: swap`:
- **Display / Títulos:** `Plus Jakarta Sans` — Pesos: `600, 700, 800` (geometría moderna, cálida y excelente renderizado de signos en español `¡ ¿ ñ`).
- **Cuerpo / UI / Cifras:** `Inter` — Pesos: `400, 500, 600` con `font-variant-numeric: tabular-nums` obligatorio en soles (`S/`), TEA/TREA, cuotas mensuales, horarios, teléfonos y métricas.

## 5. Geometría e Iconografía
- **Escala de espaciado base:** `4px` (`4, 8, 12, 16, 24, 32, 48, 64, 96`).
- **Contenedor máximo:** `1200px` con padding lateral fluido `clamp(1rem, 4vw, 2rem)` y bordes izquierdo/derecho alineados en todo el documento.
- **Radios:** Botones/Inputs `8px` · Tarjetas `12px` · Simuladores/Modales/Sheets `16px`.
- **Iconografía:** Iconos SVG inline consistentes estilo **Lucide** (`stroke-width: 1.75px`). **Cero emojis en UI.**

## 6. Navegación, Secciones, Estados y Movimiento
- **Navegación Desktop:**
  - Barra superior institucional con `Jr. Comercio 512, Coracora`, horario `(L-V) 08:30 - 18:30 · (S) 09:00 - 13:00` y teléfono fijo `+51 66 616 270`.
  - Header sticky con escudo oficial `COOPANCAS`, navegación principal (`Inicio`, menú desplegable accesible `Conócenos` con Nuestra Historia, Quiénes Somos, Estatuto, Órganos de Gobierno y Gerencia; `Aportes`, `Créditos`, `Ahorros`, `Agencias`, `Noticias`) y botón `Hazte Socio`.
- **Navegación Móvil (Thumb Zone):** Menú lateral/drawer accesible (`<dialog>` / panel táctil) + barra inferior fija con accesos directos a `Simular`, `Llamar` y `Hazte Socio` (`min-height: 48px`, separación `≥ 8px`).
- **Módulos funcionales clave:**
  - **Simulador de Ahorro:** Ahorro Personal y Plazo Fijo con cálculo compuesto referencial (TREA), slider + input numérico en soles (`S/`) y traspaso directo al formulario de analista.
  - **Simulador de Créditos:** Créditos para Estudios, Emprendedor y Personal con fórmula francesa de cuotas iguales, desglose de cuota mensual e interés total referencial y envío directo a Solicitar Analista.
  - **Solicitar Analista / Hazte Socio:** Validación post-interacción (`:user-invalid` + JS accesible por campo), estados de envío/confirmación realistas y opción de contacto telefónico directo.
  - **Visor Institucional (`<dialog>` nativo con light-dismiss):** Permite consultar sin salir de la landing cada apartado del menú (*Nuestra Historia*, *Quiénes Somos*, *Estatuto*, *Asamblea de Delegados*, *Consejo de Administración*, *Consejo de Vigilancia*, *Comité de Educación*, *Comité Electoral*, *Gerencia*, *Noticias* y requisitos por producto).
- **Movimiento:** Transiciones `150ms–200ms ease-out` solo en `transform` y `opacity`, hover aislado a `@media (hover: hover) and (pointer: fine)` y respeto total a `prefers-reduced-motion: reduce`.
