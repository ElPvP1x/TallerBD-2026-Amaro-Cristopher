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

Todas las páginas comparten un solo archivo de estilos en css/estilos.css y un solo archivo de JavaScript en js/app.js, de modo que si cambio un color o un comportamiento se cambia en todo el sistema.

El diseño es responsivo, en computadora el menú está fijo a la izquierda y en el celular se esconde y se abre con un botón, y las tablas se convierten en tarjetas para que no haya que moverse de lado.

Con JavaScript hice el buscador y los filtros de las tablas, las ventanas para agregar y editar, la confirmación antes de dar de baja, los avisos cuando algo se guarda, el modo oscuro y la validación de los formularios, que revisa por ejemplo que la fecha prevista de devolución no sea antes de hoy.

Algunas reglas de la base de datos también se ven en la interfaz, en el formulario de préstamo solo aparecen los equipos disponibles, los equipos se dan de baja en lugar de borrarse y en catálogos no se puede eliminar un departamento o categoría que ya tiene registros, igual que con el ON DELETE RESTRICT.

Para verlo basta con abrir web/login.html en el navegador.

Cómo está organizado el repo

En la carpeta sql van los scripts de la base de datos, en la carpeta web van las páginas del sistema con sus estilos y su JavaScript, y en la carpeta docs van el diagrama y la documentación.

Lo que falta

Todavía falta el backend en PHP y la entrega final, que va a llevar los datos de prueba, el procedimiento almacenado, la función, el trigger y el manual de instalación.
