Sistema de control de préstamos de equipo

Proyecto integrador de Taller de Base de Datos 2026, hecho por Cristopher Amaro Granero

De qué trata

El departamento de Soporte y Servicios Tecnológicos presta laptops, proyectores, kits de electrónica y otros equipos al personal de la institución, y hasta ahora lo controlaban a mano y con archivos de Excel, lo que les ha causado problemas como equipos que aparecen disponibles cuando en realidad siguen prestados, devoluciones que nunca se anotan o laptops en mantenimiento que alguien termina prestando porque nadie avisó.

La idea de este proyecto es hacer una aplicación web sencilla donde se registren los equipos, las personas que los piden y cada préstamo con su devolución, para que siempre se sepa qué está disponible, quién tiene cada cosa y qué préstamos ya se pasaron de la fecha, y se va a desarrollar con Linux, Apache, PHP 8 y MariaDB, con la interfaz en HTML, CSS y algo de JavaScript.

Avance 1, la base de datos

En esta primera parte solo está la estructura de la base de datos, que se encuentra en el archivo base_datos.sql dentro de la carpeta sql y que crea las tablas con sus llaves y relaciones.

Diagrama

![Diagrama E-R](docs/diagrama_er.png)

Las tablas

Para sacar las tablas leí la solicitud del departamento y fui separando las cosas de las que había que guardar información, y al final quedaron seis.

La tabla departamento guarda las áreas de la institución y la hice aparte para no tener que escribir el nombre del área a mano en cada persona, porque si no podría quedar "Sistemas", "sistemas" y "SISTEMAS" como si fueran áreas distintas, y por esa misma razón hice la tabla categoria, que guarda el tipo de equipo, como laptop o proyector.

La tabla usuario es para los encargados que van a usar el sistema y tiene un rol que puede ser Administrador o Consulta, ya que el departamento pide que no todos puedan modificar la información, además de que la contraseña se guarda como hash y no en texto normal.

La tabla solicitante guarda a las personas que piden equipo, cada una identificada con su número institucional que no se puede repetir, mientras que la tabla equipo guarda cada equipo físico con su número de inventario, que también es único porque pueden tener cinco laptops del mismo modelo y aun así necesitan distinguir cada una.

La tabla prestamo es la principal, ya que guarda qué equipo se prestó, a quién, quién lo entregó, cuándo se hizo y para cuándo debe regresar, además de los datos de la devolución.

Cómo se relacionan

Un departamento tiene varios solicitantes y una categoría tiene varios equipos, un equipo puede tener muchos préstamos con el tiempo aunque solo uno activo a la vez, un solicitante también puede tener muchos préstamos y la tabla usuario se relaciona dos veces con prestamo, una con el encargado que entregó el equipo y otra con el que lo recibió de vuelta.

Todas las llaves foráneas tienen ON DELETE RESTRICT, así que no se puede borrar, por ejemplo, un solicitante que ya tiene préstamos registrados.

Algunas cosas que decidí y por qué

Pensé en hacer una tabla aparte para las devoluciones, pero como cada préstamo solo puede tener una devolución preferí meterla como columnas dentro de prestamo, con la fecha real de devolución, quién la recibió y en qué condición llegó, de modo que si la fecha real de devolución está vacía quiere decir que el préstamo sigue activo, y eso me va a facilitar las consultas de préstamos activos y vencidos.

Los equipos no se borran porque el departamento pidió no perder el historial aunque un equipo deje de usarse, así que en lugar de borrarlo se le pone el estado Baja.

También separé el estado de la condición porque son cosas distintas, ya que el estado dice si el equipo está Disponible, Prestado, en Mantenimiento o dado de Baja, mientras que la condición dice cómo está físicamente, que puede ser Bueno, Regular o Dañado, y aunque al principio quería usar un solo campo, se mezclaban dos ideas diferentes.

Lo que más me costó resolver fue evitar que un equipo se preste dos veces, y para eso agregué una columna calculada llamada equipo_activo que tiene el id del equipo mientras el préstamo está activo y se vuelve NULL cuando se devuelve, y le puse UNIQUE, que sí permite varios NULL, de forma que puede haber muchos préstamos ya devueltos del mismo equipo pero nunca dos activos, y aunque dos encargados intenten prestar el mismo proyector casi al mismo tiempo la base de datos rechaza el segundo.

Por último agregué algunas validaciones con CHECK para que la fecha prevista de devolución no pueda ser antes del préstamo y para que, cuando se registre una devolución, vengan juntos la fecha, quién la recibió y la condición, y así no quede una devolución a medias.

Cómo crear la base de datos

El script ya no crea la base de datos, porque en el servidor cada quien tiene una base asignada y no hay permisos para crear otra, así que primero se selecciona la base donde se va a instalar y después en phpMyAdmin se va a la pestaña Importar, se elige el archivo base_datos.sql de la carpeta sql y se le da Continuar, o también se puede desde la terminal con el comando mysql -u usuario -p nombre_de_la_base < sql/base_datos.sql, y como el script borra las tablas al inicio se puede ejecutar desde cero las veces que sea necesario.

Corrección del primer avance

En la revisión el script falló en MariaDB 11.8 con el error 1901 al crear la tabla prestamo, porque la columna generada equipo_activo se calcula a partir de id_equipo y esa columna tenía una llave foránea con ON UPDATE CASCADE, algo que MariaDB no permite ya que el cascade cambiaría id_equipo por dentro sin que se recalcule la columna generada, y en mi equipo no salió el error porque XAMPP trae MariaDB 10.4, que no hace esa validación.

Al probar la corrección en MariaDB 11.8 apareció el mismo error con id_usuario_recibe, que se usa en un CHECK y también tenía ON UPDATE CASCADE, así que cambié todas las llaves foráneas de prestamo a ON UPDATE RESTRICT, lo cual no afecta al sistema porque los id son AUTO_INCREMENT y nunca se modifican, y después de eso el script se ejecutó completo en MariaDB 11.8.6 dos veces seguidas desde cero y con un usuario que solo tiene permisos sobre su propia base.

Avance 2, el frontend

En esta parte hice la interfaz del sistema solo con HTML, CSS y JavaScript, sin frameworks ni librerías externas, y todavía no se conecta a la base de datos, así que las tablas muestran datos de ejemplo escritos a mano.

Son siete páginas que están en la carpeta web, el inicio de sesión, el panel de inicio con los totales y los préstamos que requieren atención, préstamos, equipos, solicitantes, catálogos para departamentos y categorías, y usuarios.

Los formularios tienen los mismos campos que las tablas de la base de datos y usan los mismos nombres, por ejemplo id_equipo o fecha_devolucion_prevista, para que en el siguiente avance solo haya que recibirlos en PHP.

Todas las páginas comparten los mismos estilos y el mismo JavaScript, de modo que si cambio un color o un comportamiento se cambia en todo el sistema. Al principio eran un solo archivo de estilos y uno de JavaScript, y después los dividí por tema como explico en la sección de cómo está organizado el repo.

El diseño es responsivo, en computadora el menú está fijo a la izquierda y en el celular se esconde y se abre con un botón, y las tablas se convierten en tarjetas para que no haya que moverse de lado.

Con JavaScript hice el buscador y los filtros de las tablas, las ventanas para agregar y editar, la confirmación antes de dar de baja, los avisos cuando algo se guarda, el modo oscuro y la validación de los formularios, que revisa por ejemplo que la fecha prevista de devolución no sea antes de hoy.

Algunas reglas de la base de datos también se ven en la interfaz, en el formulario de préstamo solo aparecen los equipos disponibles, los equipos se dan de baja en lugar de borrarse y en catálogos no se puede eliminar un departamento o categoría que ya tiene registros, igual que con el ON DELETE RESTRICT.

Avance 3, el backend en PHP

En esta parte conecté las páginas a MariaDB con PHP 8, así que las páginas pasaron de .html a .php y ahora todo lo que se ve y se guarda viene de la base de datos.

La conexión está en web/includes/bd.php y usa PDO con consultas preparadas, donde los datos que escribe la persona viajan separados del SQL, y así nadie puede meter código en un campo para cambiar la consulta, que es lo que se conoce como inyección SQL.

Cada módulo tiene sus operaciones, en equipos y solicitantes se puede agregar, consultar y editar, en catálogos se agregan y eliminan departamentos y categorías, en usuarios se crean, editan y desactivan encargados, y en préstamos se registran los préstamos y las devoluciones.

Las consultas para mostrar la información usan JOIN, por ejemplo la lista de préstamos junta las tablas prestamo, equipo, solicitante, departamento y usuario para mostrar en una sola fila qué se prestó, a quién, de qué área y quién lo entregó.

Registrar un préstamo y una devolución se hace con una transacción, porque además de guardar el préstamo hay que cambiar el estado del equipo, y si algo falla a la mitad se deshace todo con rollBack para que nunca quede un préstamo guardado con el equipo marcado como disponible.

Dentro de esa transacción el equipo se lee con FOR UPDATE, que lo bloquea hasta terminar, y si aun así dos encargados intentan prestar el mismo equipo al mismo tiempo, el UNIQUE de equipo_activo rechaza el segundo y PHP muestra un mensaje en lugar del error de la base.

Cuando un equipo se devuelve en condición Dañado pasa solo a Mantenimiento, para que nadie lo vuelva a prestar así, y un equipo prestado no se puede dar de baja ni cambiar de estado a mano.

El inicio de sesión compara la contraseña con password_verify contra el hash guardado en la tabla usuario, y los usuarios con rol Consulta pueden ver todo pero no modificar nada, porque PHP revisa el rol antes de cada cambio y no solo esconde los botones.

Cada formulario lleva un código secreto de la sesión, llamado token CSRF, para que otra página no pueda mandar formularios a nombre del usuario, y todo el texto que se imprime en la página pasa por htmlspecialchars para que nadie pueda meter código HTML o JavaScript en un nombre.

Los datos de la conexión van en web/config/config.php, que no se sube a GitHub porque lleva la contraseña de la base, y en su lugar está config.ejemplo.php para copiarlo y llenarlo.

Al script base_datos.sql le agregué datos de prueba, con las fechas calculadas a partir del día en que se ejecuta para que siempre haya préstamos activos, vencidos y devueltos.

Los usuarios de prueba son lmendez y cruiz con rol Administrador y contraseña Admin2026, y atorres con rol Consulta y contraseña Consulta2026, además de jsilva que está desactivado para probar que no puede entrar.

Para correrlo en XAMPP se copia la carpeta web dentro de htdocs, se copia config.ejemplo.php como config.php con los datos de la base, se importa sql/base_datos.sql y se abre localhost en el navegador.

Cómo está organizado el repo

El repo tiene tres carpetas, sql para la base de datos, web para el sistema y docs para el diagrama y el manual, y dentro de cada una cada cosa está en su propio archivo para saber dónde buscar cuando haya que cambiar algo.

En la carpeta sql hay un archivo por cada objeto de la base de datos, repartidos en carpetas numeradas en el orden en que se ejecutan. La carpeta 00_base borra las tablas anteriores, 01_tablas tiene una tabla por archivo (departamento, categoria, usuario, solicitante, equipo y prestamo) y debajo de cada tabla van sus datos de prueba, para tener juntos la tabla y su información, 02_funciones tiene fn_dias_retraso, 03_procedimientos tiene sp_registrar_prestamo y sp_registrar_devolucion, y 04_triggers tiene los tres triggers de la tabla prestamo. La carpeta 05_pruebas tiene los ejemplos de uso y no se importa. Los archivos de las funciones, los procedimientos y los triggers empiezan con DROP IF EXISTS, así que si hay que cambiar uno solo se edita su archivo y se ejecuta nada más ese, sin tocar las tablas. El archivo base_datos.sql que se importa no se edita a mano, se genera juntando todos con el comando php construir.php dentro de la carpeta sql, y ya viene armado en el repo. El archivo administracion.sql queda aparte porque lo corre quien administra el servidor.

En la carpeta web cada página tiene un archivo corto en la raíz, como equipos.php, que solo carga tres piezas que están en web/paginas/equipos. El archivo acciones.php tiene lo que pasa cuando se manda un formulario, o sea agregar, editar o dar de baja, el archivo consultas.php tiene los SELECT con los datos que se muestran, y el archivo vista.php tiene el HTML. Lo mismo pasa con index, prestamos, solicitantes, catalogos y usuarios, y el login, que tiene el HTML más grande, se divide además en escena.php con el dibujo del fondo, portada.php con el texto y formulario.php con el cuadro de usuario y contraseña.

Lo que comparten todas las páginas está en web/includes, repartido por tema. El archivo bd.php tiene la conexión, sesion.php tiene el usuario y los permisos, csrf.php tiene la protección de los formularios, avisos.php los avisos de una sola vez, validacion.php lo que se acepta en cada campo, utilidades.php y formato.php las funciones de apoyo, plantilla.php el menú y la estructura de la página, etiquetas.php las etiquetas de color y recursos.php la lista de estilos y scripts que se cargan.

Los estilos de web/css y el JavaScript de web/js están divididos por tema y numerados en el orden en que se cargan, por ejemplo 05_botones.css, 09_tablas.css o 08_validacion.js, y el orden está escrito en includes/recursos.php. Las carpetas includes, paginas y config llevan un archivo .htaccess que impide abrirlas desde el navegador.

Avance 4, la programación en la base de datos

En esta parte pasé la lógica importante del sistema de PHP a la propia base de datos, para que las reglas se cumplan siempre, aunque alguien inserte datos desde fuera de la aplicación. Está en las carpetas 03_funciones, 04_procedimientos y 05_triggers de sql, y queda al final de base_datos.sql, después de los datos de prueba, porque el trigger de inserción revisa el estado de los equipos y los datos de prueba ya traen equipos prestados.

La función fn_dias_retraso recibe el id de un préstamo y devuelve cuántos días de retraso lleva, contando hasta hoy si sigue activo o hasta la fecha real si ya se devolvió, y devuelve 0 si no hay retraso.

El procedimiento sp_registrar_prestamo registra un préstamo dentro de una transacción. Bloquea el equipo con FOR UPDATE, revisa que esté disponible, que el usuario esté activo y que la fecha prevista esté entre hoy y un año, guarda el préstamo y hace COMMIT, y si algo falla hace ROLLBACK y devuelve el error con un mensaje que la aplicación muestra tal cual. El procedimiento sp_registrar_devolucion hace lo mismo con la devolución y avisa en qué estado quedó el equipo.

Hay tres triggers sobre la tabla prestamo. Uno se ejecuta antes de insertar y rechaza el préstamo si el equipo no está disponible o si el solicitante está inactivo, otro se ejecuta después de insertar y pone el equipo en Prestado, y el tercero se ejecuta cuando se registra la devolución y deja el equipo Disponible, o en Mantenimiento si regresó dañado, guardando también la condición en que llegó. Así el cambio de estado del equipo ya no depende de que PHP se acuerde de hacerlo.

Con esto prestamos.php ya no repite la transacción, solo llama con CALL a los dos procedimientos y muestra el mensaje que regresan. En sql/06_pruebas hay ejemplos comentados para probar la función, los procedimientos y una transacción con ROLLBACK.

El script sql/administracion.sql se ejecuta aparte y lo corre quien administra el servidor, después de base_datos.sql. Crea dos roles, rol_app_web y rol_consulta, y dos usuarios, app_prestamos para la aplicación y reportes_prestamos para sacar reportes. Apliqué el mínimo de privilegios, así que la aplicación puede leer, agregar y editar los registros pero no puede escribir directamente en la tabla prestamo, solo puede llamar a los procedimientos, y el usuario de reportes solo puede leer y ni siquiera ve la tabla usuario porque tiene los hashes de las contraseñas. Las contraseñas del script son de ejemplo y hay que cambiarlas, y las reales no se suben al repositorio.

Probé que la aplicación con el usuario app_prestamos puede prestar con el procedimiento pero la base le niega un INSERT directo, un UPDATE directo y un DROP, y que el usuario de reportes no puede modificar nada ni ejecutar los procedimientos.

El manual de instalación está en docs/manual_instalacion.pdf y explica cómo instalar, importar la base, configurar la conexión de PHP con MariaDB y subir el sistema por FTP.
