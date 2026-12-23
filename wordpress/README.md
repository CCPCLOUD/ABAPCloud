# Tema de WordPress: Consejo Iberoamericano de Arte, Psicología y Educación

Tema de bloques hecho a partir del diseño de Figma ("Inicio – desk", 1440 px).
Todos los textos, botones e imágenes se editan desde el editor visual de WordPress.

## Qué hay en esta carpeta

| Archivo | Qué es |
| --- | --- |
| `cipe.zip` | **Tema** (diseño): cabecera, páginas, colores, tipografía |
| `iberoape.zip` | **Plugin** (funciones): formularios, registro de proyectos y buscador |

El tema necesita el plugin para los formularios y el buscador del registro.

## Instalar / actualizar en LocalWP

1. **Plugin primero:** **Plugins → Añadir nuevo plugin → Subir plugin** → `iberoape.zip` → **Instalar ahora** → **Activar**.
2. **Tema:** **Apariencia → Temas → Añadir nuevo tema → Subir tema** → `cipe.zip` → **Instalar ahora** → **Reemplazar el actual por el subido** (o **Activar** si es la primera vez).
3. Abre cualquier pantalla del panel: el tema aplica solo el diseño a las páginas del menú que estén **vacías** (nunca toca una página con contenido).

Para actualizar más adelante repite los pasos: WordPress ofrecerá **Reemplazar el actual por el subido**.

## Plugin IberoAPE (menú **IberoAPE** del panel)

- **Registro de proyectos / Añadir proyecto**: alta de cada proyecto avalado (nombre, número de registro, institución, alcance, fechas y estado). Aparece en el buscador de *Consultar registro* y en el del Inicio. Si la vigencia terminó, la web muestra «Vencido» automáticamente. Debajo del buscador hay un botón **Ver todos los registros** que muestra la tabla completa (ordenada por número de registro); el nombre de cada proyecto abre su ficha. El botón se puede ocultar o cambiar de texto en el panel lateral del bloque *Buscador del registro*.
- **Solicitudes de aval**: lo que llega desde *Solicitar aval*. Cada una tiene un **Estado** (Nueva, Documentación, Evaluación, Dictamen…) y **Notas internas**.
- **Mensajes de contacto**: lo que llega desde *Contacto*.
- **Ajustes** (solo Administrador): correo que recibe los avisos, asunto de esos correos y nombre del remitente, y opciones de los desplegables (tipos de proyecto y motivos de consulta).

**Quién puede gestionarlo** (desde la versión 1.1.0 del plugin): solo el **Administrador** y los usuarios con el rol
**Gestor del registro**. Este rol ve únicamente el menú IberoAPE (registro, solicitudes y mensajes); no puede tocar
páginas, diseño, plugins ni ajustes. Los demás roles (Editor, Autor…) no tienen acceso. Los visitantes de la web solo
pueden buscar en el registro y enviar formularios.

**Aviso de privacidad** (desde el tema 0.5.0 y el plugin 1.2.0): el tema crea la página **Aviso de privacidad** como
**borrador**, con un texto base para España (RGPD y LOPDGDD), y la marca en **Ajustes → Privacidad**. Hay que completar
los datos entre [corchetes], revisarlo con asesoría legal y **publicarlo**. Una vez publicado, aparece el enlace en el pie
de página y en la casilla obligatoria «He leído y acepto el aviso de privacidad» de los formularios. Cada solicitud y
mensaje guarda la fecha de aceptación. El texto breve bajo la casilla se cambia en **IberoAPE → Ajustes**.

Los formularios tienen protección contra spam (campo trampa, tiempo mínimo y límite de envíos por IP).
Lo enviado **siempre** queda guardado en el panel aunque el aviso por correo no llegue.
En Local los correos se ven en **Tools → Mailpit**; en AWS hará falta configurar un servicio de envío (SMTP).

## Editar la página de Inicio

**Páginas → Inicio → Editar**. Desde la versión 0.6.0 toda la web está en esta página: portada, pasos, buscador y las
secciones Quiénes somos, Cuerpo colegiado, Solicitar aval, Consultar registro y Contacto. Haz clic en cualquier texto
para cambiarlo y pulsa **Guardar**. La cabecera, el menú y el pie se editan en **Apariencia → Editor**.

- **Logotipo**: incluido en el tema (`assets/images/logo.svg`), redibujado a partir del original.
- **Menú**: Apariencia → Editor → Navegación. Desde la versión 0.6.0 los enlaces llevan a las secciones del Inicio: `/#quienes-somos`, `/#cuerpo-colegiado`, `/#solicitar-aval`, `/#consultar-registro` y `/#contacto`. Cada sección es un bloque **Grupo** con ese nombre en *Avanzado → Ancla HTML*; si añades una sección nueva, ponle un ancla y crea en el menú un enlace `/#tu-ancla`.
- **Botones**: en el panel derecho → *Estilos* puedes elegir **Con flecha** o **Contorno con flecha**.
- **Colores y tipografía**: Apariencia → Editor → Estilos. La paleta del diseño ya está cargada (Crema, Verde petróleo, Salvia, Ocre, Texto).
- **Patrones**: en el insertador (+) → Patrones → *Consejo Iberoamericano* están las secciones de Inicio para reutilizarlas en otras páginas.

> Ajustes recomendados: **Ajustes → Enlaces permanentes → Nombre de la entrada**.

## Contenido del tema

| Archivo | Para qué sirve |
| --- | --- |
| `cipe/theme.json` | Colores, tipografía (Inter, incluida en el tema), tamaños y espaciados |
| `cipe/style.css` | Detalles visuales: botones con flecha, pasos 1-2-3, buscador, menú activo |
| `cipe/functions.php` | Carga de estilos, estilos de botón y marca del menú activo |
| `cipe/parts/` | Cabecera y pie de página |
| `cipe/templates/` | Plantillas: página, página sin título y listado |
| `cipe/patterns/` | Secciones del Inicio y diseño de cada página del menú |
| `iberoape/` | Código del plugin (formularios, registro, buscador) |

## Volver a generar los ZIP

```bash
cd wordpress && rm -f cipe.zip iberoape.zip && zip -r cipe.zip cipe -x '*.DS_Store' && zip -r iberoape.zip iberoape -x '*.DS_Store'
```

## Tienda (WooCommerce) – pago de la aplicación del aval

1. **Plugins → Añadir nuevo plugin** → busca **WooCommerce** → **Instalar ahora** → **Activar**.
2. En el asistente de WooCommerce indica el país de la tienda y la **moneda**. Puedes saltar lo demás.
3. Al volver al Escritorio, el plugin IberoAPE (1.6.0 o posterior) crea solo el producto **«Aplicación para aval de proyecto y/o programa educativo»** (4,450.00, virtual, una unidad por compra, SKU APLICAAVAL2023). El precio y el texto se cambian en **Productos**.
4. **Moneda:** WooCommerce → Ajustes → General → Opciones de moneda → **Peso mexicano ($)**, separador de miles «,», decimal «.», 2 decimales.
   **Métodos de pago** (WooCommerce → Ajustes → Pagos):
   - **Stripe** (tarjetas, Apple Pay/Google Pay y, opcional, OXXO): plugin oficial «WooCommerce Stripe Payment Gateway».
   - **PayPal**: plugin oficial «WooCommerce PayPal Payments», con una cuenta PayPal **Business**. Para no mostrar dos formularios de tarjeta, deja las tarjetas en Stripe y usa PayPal solo con su botón.
   - Prueba primero en modo de prueba (Stripe) y *sandbox* (PayPal); los cobros reales se activan en AWS con HTTPS.
5. **Lanzar la tienda:** WooCommerce → Inicio → «Lanzar tienda» (o WooCommerce → Ajustes → Visibilidad del sitio → En vivo). Mientras está en «Próximamente», los visitantes no pueden pagar.

El botón **«Realice su pago aquí»** de Solicitar aval no necesita enlace: si el producto está publicado, lleva directamente a **Finalizar compra** con la aplicación ya en el carrito (sin cuenta de cliente). En el pago se pide el **nombre del proyecto**, que aparece en el pedido y en los correos. Los pedidos están en **WooCommerce → Pedidos**.

## Historial de versiones

- **0.8.2** (+ plugin IberoAPE 1.6.0) – Tienda con WooCommerce: el plugin crea el producto de la aplicación del aval y el botón «Realice su pago aquí» lleva a Finalizar compra con él en el carrito; campo obligatorio «Nombre del proyecto» en el pago; sin doble añadido al carrito. El tema quita el icono de cuenta y el mini carrito que WooCommerce añade a la cabecera y usa su cabecera y pie en Finalizar compra.
- **0.8.1** – Documentos de Solicitar aval incluidos en el tema (assets/docs): «Bases y requisitos» (PDF) y «Formato de aplicación» (Word). Al instalarlo se copian a la Biblioteca de medios y se enlazan a sus botones (se abren en pestaña nueva), solo si esos botones aún no tenían enlace. El botón de pago sigue pendiente de enlace.
- **0.8.0** – Sección Solicitar aval: botón «Bases y requisitos» antes del formulario y, después, «Descargue el formato de aplicación aquí» y «Realice su pago aquí». Los enlaces se ponen en el editor (bloque Botón → enlace); mientras un botón no tiene enlace, los visitantes no lo ven y quien edita lo ve con borde discontinuo y «Falta el enlace». Se añaden al Inicio una sola vez, con revisión previa.
- **Plugin IberoAPE 1.5.0** – En IberoAPE → Ajustes se pueden cambiar el asunto de los avisos por correo (con {nombre}, {correo}, {motivo}, {institucion}, {tipo}) y el nombre del remitente.
- **Plugin IberoAPE 1.4.2** – El buscador no distingue tildes ni mayúsculas («PSICOLOGÍA» encuentra «Psicologia»), busca también en el alcance y admite varias palabras en cualquier orden.
- **Plugin IberoAPE 1.4.1** – Si un proyecto se guarda sin nombre, la web usa la primera línea del «Alcance del aval» (o «—») y el panel muestra un aviso para completarlo.
- **Plugin IberoAPE 1.4.0** – Botón «Ver todos los registros» debajo del buscador: muestra todos los proyectos publicados en una tabla (en móvil, una tarjeta por proyecto) y «Ocultar el listado» para cerrarla.
- **0.7.2** – Un punto menos: todos los títulos de bloque (portada incluida) a 36 px y todos los textos «Grande» a 22 px. Los botones se quedan en 24 px.
- **0.7.1** – Apartado «Embajadoras» en Cuerpo colegiado: cinco tarjetas con foto, país, nombre, formación y trayectoria desplegable («Ver trayectoria»). Sustituye a las tres tarjetas de ejemplo si no se habían editado. Fotos copiadas a la Biblioteca de medios.
- **0.7.0** – Ficha de la Directora General (foto, cargo, formación y biografía) en la sección Cuerpo colegiado, antes de las tarjetas de miembros. La foto se copia a la Biblioteca de medios para poder cambiarla desde el editor.
- **0.6.2** – Todos los textos de tamaño «Grande» (entradillas, párrafos de Quiénes somos, pasos…) a 24 px con el mismo interlineado que el texto de la portada.
- **0.6.1** – Títulos de la portada y de cada sección en mayúsculas y más pequeños (48 px y 40 px); entradillas bajo los títulos a 24 px; corregidas palabras pegadas en móvil al quitar saltos de línea.
- **0.6.0** (+ plugin IberoAPE 1.3.0) – Web de una sola página: todo el contenido en el Inicio (una sección debajo de otra, con el contenido actual de cada página), menú que lleva a cada sección con desplazamiento suave y marca la sección visible, cabecera fija, cierre del menú del móvil al elegir sección. Las páginas sueltas pasan a borrador y sus direcciones antiguas redirigen a su sección. El buscador del Inicio muestra los resultados en la sección Consultar registro. Antes del cambio se guarda una revisión del Inicio.
- **0.5.1** (+ plugin IberoAPE 1.2.1) – Aviso de privacidad pensado para personas de cualquier país: apartado «Personas de cualquier país», transferencias internacionales a miembros del Consejo fuera de la UE (decisiones de adecuación y cláusulas contractuales tipo), derechos ARCO, plazo de respuesta, autoridad del propio país y edad mínima de 18 años. El texto se actualiza solo si el borrador no se había editado.
- **0.5.0** (+ plugin IberoAPE 1.2.0) – Página «Aviso de privacidad» (borrador para España), enlace en el pie de página, casilla de aceptación obligatoria en los formularios con fecha guardada e información básica de privacidad editable.
- **Plugin IberoAPE 1.1.0** – Nuevo rol «Gestor del registro»; el registro, las solicitudes y los mensajes solo los gestionan ese rol y el Administrador.
- **0.4.0** (+ plugin IberoAPE 1.0.0) – Páginas Quiénes somos, Cuerpo colegiado, Solicitar aval, Consultar registro y Contacto según Figma; formularios y registro funcionales; ancho de contenido 1126 px; ajustes finos de espacios del Inicio (solo si no se había editado).
- **0.3.0** – Logotipo definitivo (SVG redibujado del original) y título de portada ajustado a las medidas del diseño (60 px).
- **0.2.0** – El Inicio pasa a ser una página normal (se crea y configura sola). Nueva plantilla *Página sin título*, patrón *Inicio – Página completa*, imagen de vista previa del tema y pie de página siempre abajo.
- **0.1.0** – Primera versión: cabecera, menú y página de Inicio.
