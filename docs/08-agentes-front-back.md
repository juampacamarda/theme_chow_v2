# Agentes Front y Back del Chow Theme

> Dos agentes con alcances separados y comunicación recíproca. El front hace
> interfaz; el back hace todo lo demás. Ninguno hace el trabajo del otro sin un
> pedido explícito.

## OpenDesign no es un agente de opencode

- **OpenDesign** (`open-design.ai`) es una aplicación externa de diseño y prototipado
  (desktop/cloud, Apache-2.0). Genera prototipos HTML/CSS, puede usar opencode como
  agente de código y exporta HTML, PDF o PNG. No lee `.opencode/agent/*.md` por sí
  sola ni participa del `task` de opencode.
- **`chow-frontend`** es el agente interno de opencode. Lee `docs/07`, integra y
  valida el export de OpenDesign en el theme, y delega el backend en `chow-backend`.
- **Puente:** OpenDesign produce el prototipo/export → `chow-frontend` lo implementa
  y adapta a las reglas del theme → `chow-backend` resuelve datos, lógica e
  integración.

La comunicación recíproca de este documento es entre `chow-frontend` y
`chow-backend`. La comunicación con OpenDesign externo es por prompt, export o
archivos, no por `task`.

## Puente portable con OpenDesign

| Archivo | Para qué |
|---|---|
| `AGENTS.md` (raíz) | Lo lee OpenCode; por eso también las sesiones que OpenDesign lanza con OpenCode. Define el modo prototipo y las reglas. |
| `DESIGN.md` (raíz) | Sistema de diseño para vincular en OpenDesign antes de generar. |
| `prototypes/{slug}/` | Salida de los prototipos. No se toca el theme en esa pasada. |
| `docs/09-opendesign-brief.md` | Brief listo para pegar en OpenDesign. |

Flujo: OpenDesign genera en `prototypes/{slug}/` → `chow-frontend` integra en el
theme → `chow-backend` resuelve datos/lógica si hace falta.

## Revisión visual → OpenDesign

1. El usuario ejecuta `/review-visual {url|slug}`.
2. `chow-lead` usa Playwright MCP (`http://localhost:10068`), captura desktop,
   tablet y mobile, y guarda en `prototypes/reviews/{slug}/`.
3. `chow-lead` escribe `prototypes/reviews/{slug}/brief.md` con
   `docs/10-visual-review-template.md`. No edita el theme.
4. El usuario pega o adjunta el brief en OpenDesign.
5. OpenDesign ejecuta los ajustes con sus skills y entrega en
   `prototypes/{slug}/`.
6. `chow-frontend` integra; `chow-backend` resuelve datos/lógica si hace falta.

Playwright MCP está configurado en `opencode.json` con
`@playwright/mcp` en modo headless e isolated.

## Roster

| Agente | Archivo | Alcance | Fuente de verdad |
|---|---|---|---|
| `chow-lead` | `.opencode/agent/chow-lead.md` | Router por defecto: clasifica y deriva, no implementa | Este documento |
| `chow-frontend` | `.opencode/agent/chow-frontend.md` | UI, plantillas, CSS base y de plantillas, responsive, accesibilidad visual, integración de exports de diseño | `docs/07-opendesign-frontend.md` |
| `chow-backend` | `.opencode/agent/chow-backend.md` | PHP, hooks, SCF/ACF, importer, WooCommerce, seguridad, performance, i18n, packaging, releases, QA, licencias, operaciones | Este documento + `docs/01` a `docs/07` |

## Matriz de alcance

| Tarea | chow-frontend | chow-backend |
|---|---|---|
| Crear plantilla o sección | Sí | No |
| CSS, layout, responsive | Sí | No |
| Tipografía y colores visuales | Sí | No |
| Componentes de interfaz | Sí | No |
| Export de diseño → integración | Sí | No |
| Hooks y filtros PHP | No | Sí |
| SCF/ACF y `acf-json` | No | Sí |
| Importer, loader y demos | No | Sí |
| Overrides de WooCommerce | No | Sí |
| Seguridad y escapes PHP | No | Sí |
| Performance backend | No | Sí |
| i18n y text domain | No | Sí |
| Packaging, versión y release | No | Sí |
| Licencias y dependencias | No | Sí |
| QA y CI | No | Sí |
| Deploy y operaciones | No | Sí |

## Router por defecto

`chow-lead` es el agente primario y por defecto del proyecto (definido en
`opencode.json` con `"default_agent": "chow-lead"`). Cada sesión nueva arranca en
él. Su trabajo es clasificar el pedido y derivarlo:

- FRONT → `chow-frontend`.
- BACK → `chow-backend`.
- MIXED → divide y encadena según dependencia.
- DUDA → pregunta antes de delegar.

No implementa ni edita archivos. Si el pedido es chico, igual lo delega al
especialista. Esto evita que el agente equivocado toque archivos fuera de su
alcance.

## Comunicación recíproca

Hay dos canales. Usar los dos: el síncrono para resolver, el archivo para dejar
traza.

### 1. Síncrono (preferido)

Cada agente puede invocar al otro con la herramienta `task`:

```text
chow-frontend    → task(subagent_type: "chow-backend")
chow-backend  → task(subagent_type: "chow-frontend")
```

El pedido debe ser autosuficiente porque el otro agente arranca sin contexto.

### 2. Asíncrono (respaldo y trazabilidad)

Registrar el pedido en `docs/agents/HANDOFF.md` con un ID:

- Pedido al front: `FRONT-XXX`.
- Pedido al back: `BACK-XXX`.

El otro agente lo lee al iniciar sesión y actualiza el estado.

## Formato de pedido

```text
Origen: chow-frontend | chow-backend
Destino: chow-frontend | chow-backend
Área: FRONT | BACK
Objetivo: <qué se necesita y para qué>
Contexto: <plantilla, archivo, comportamiento>
Archivos: <rutas concretas>
Restricciones: <qué no tocar>
Criterios de aceptación: <cómo se valida>
Prioridad: alta | media | baja
¿Bloquea?: sí | no
```

## Reglas de convivencia

- No editar archivos del otro alcance.
- No duplicar trabajo: si ya hay un pedido, continuarlo.
- Si una tarea cruza ambos alcances, dividirla y coordinar.
- Si un cambio del back afecta la UI, el back avisa al front antes de cerrar.
- Si un cambio del front requiere datos o lógica, el front delega en el back.
- Los pedidos rechazados se documentan con motivo.
- Toda tarea cerrada deja resumen, archivos tocados y verificación.

## Cómo se usan

Al abrir opencode, la sesión nueva arranca en `chow-lead`. Le describís la tarea
normalmente y él deriva. Si querés hablar directo con un especialista, cambialo en
el selector de agentes de la TUI.

También se pueden encadenar: el agente activo delega en el otro y recibe el
resultado. Si un agente no aparece o el default no se respeta, reiniciar opencode:
la configuración se carga al inicio.

Verificación rápida:

```bash
opencode debug config | grep default_agent
opencode agent list | grep -E "chow-lead|chow-frontend|chow-backend"
```

## Dónde viven los archivos

- Agentes: `.opencode/agent/chow-frontend.md` y `.opencode/agent/chow-backend.md`
  en la raíz del sitio.
- Espejo para trabajar desde el theme: `.opencode/agent/` del theme.
- Handoff: `docs/agents/HANDOFF.md`.
- Memoria: `~/.config/opencode/projects/chow-theme/`.

## Prioridad actual

El back tiene como bloqueantes de venta: resolver SCF vs ACF Pro, metadata del
theme, `LICENSE`/`readme.txt`/`CHANGELOG`, overrides de WooCommerce, auditoría de
seguridad y licencias de assets. El detalle está en
`.opencode/agent/chow-backend.md`, sección "Backlog inicial priorizado".
